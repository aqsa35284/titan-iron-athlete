<?php

namespace App\Http\Controllers;

use App\Services\PaymentGatewayInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function handle(Request $request, PaymentGatewayInterface $paymentGateway): JsonResponse
    {
        $rawPayload = $request->getContent();
        $signature = $request->header('X-Titan-Signature');

        if (! $paymentGateway->verifyWebhookSignature($rawPayload, $signature)) {
            return response()->json(['error' => 'Invalid webhook signature.'], 401);
        }

        $payload = json_decode($rawPayload, true);
        if (! is_array($payload) || empty($payload['event_id']) || empty($payload['event_type'])) {
            return response()->json(['error' => 'Malformed webhook payload.'], 422);
        }

        $result = $paymentGateway->processWebhook($payload);

        return response()->json($result, 200);
    }
}
