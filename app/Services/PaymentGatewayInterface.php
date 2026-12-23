<?php

namespace App\Services;

use App\Models\Order;

interface PaymentGatewayInterface
{
    /**
     * @return array{payment_status: string, order_status: string, payment_reference: string}
     */
    public function authorize(Order $order, array $paymentInput): array;

    public function verifyWebhookSignature(string $rawPayload, ?string $signature): bool;

    /**
     * @return array{status: string, duplicate: bool, order_reference: ?string}
     */
    public function processWebhook(array $payload): array;
}
