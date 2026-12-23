<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PaymentWebhookEvent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SandboxPaymentService implements PaymentGatewayInterface
{
    public function authorize(Order $order, array $paymentInput): array
    {
        $method = $paymentInput['payment_method'] ?? 'sandbox_card';

        if ($method === 'cod') {
            return [
                'payment_status' => 'pending_cod',
                'order_status' => 'confirmed',
                'payment_reference' => 'COD-'.strtoupper(Str::random(10)),
            ];
        }

        if (in_array($method, ['jazzcash', 'easypaisa', 'nayapay'], true)) {
            $sanitizedTid = strtoupper(preg_replace('/[^A-Za-z0-9\-]/', '', (string) ($paymentInput['transaction_id'] ?? '')) ?: Str::random(8));

            return [
                'payment_status' => 'pending_verification',
                'order_status' => 'pending',
                'payment_reference' => strtoupper($method).'-'.$sanitizedTid,
            ];
        }

        // Tokenized sandbox card authorization: never reads or persists raw card PAN/CVV.
        $token = (string) ($paymentInput['payment_token'] ?? 'tok_sandbox_visa_4242');

        if ($token === 'tok_sandbox_decline') {
            return [
                'payment_status' => 'failed',
                'order_status' => 'payment_failed',
                'payment_reference' => 'SBX-DECLINE-'.strtoupper(Str::random(8)),
            ];
        }

        return [
            'payment_status' => 'paid',
            'order_status' => 'processing',
            'payment_reference' => 'SBX-AUTH-'.strtoupper(Str::random(10)),
        ];
    }

    public function verifyWebhookSignature(string $rawPayload, ?string $signature): bool
    {
        if (! $signature) {
            return false;
        }

        $secret = (string) config('store.webhook_secret', '');
        if ($secret === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $rawPayload, $secret);

        return hash_equals($expected, trim($signature));
    }

    public function processWebhook(array $payload): array
    {
        $eventId = (string) ($payload['event_id'] ?? '');
        $eventType = (string) ($payload['event_type'] ?? '');
        $orderReference = isset($payload['order_reference']) ? (string) $payload['order_reference'] : null;

        return DB::transaction(function () use ($eventId, $eventType, $orderReference, $payload): array {
            if ($eventId !== '' && PaymentWebhookEvent::query()->where('event_id', $eventId)->exists()) {
                return [
                    'status' => 'already_processed',
                    'duplicate' => true,
                    'order_reference' => $orderReference,
                ];
            }

            PaymentWebhookEvent::create([
                'provider' => 'sandbox',
                'event_id' => $eventId !== '' ? $eventId : 'evt_'.Str::uuid(),
                'order_reference' => $orderReference,
                'event_type' => $eventType,
                'payload' => $payload,
                'processed_at' => now(),
            ]);

            if ($orderReference) {
                $order = Order::query()->where('reference', $orderReference)->lockForUpdate()->first();
                if ($order) {
                    if ($eventType === 'payment.succeeded') {
                        $order->update([
                            'payment_status' => 'paid',
                            'order_status' => $order->order_status === 'pending' || $order->order_status === 'payment_failed'
                                ? 'processing'
                                : $order->order_status,
                        ]);
                    } elseif ($eventType === 'payment.failed') {
                        $order->update([
                            'payment_status' => 'failed',
                            'order_status' => 'payment_failed',
                        ]);
                    } elseif ($eventType === 'payment.refunded') {
                        $order->update([
                            'payment_status' => 'refunded',
                            'order_status' => 'cancelled',
                        ]);
                    }

                    app(OrderInventoryService::class)->syncInventoryForOrder($order);
                }
            }

            return [
                'status' => 'processed',
                'duplicate' => false,
                'order_reference' => $orderReference,
            ];
        });
    }
}
