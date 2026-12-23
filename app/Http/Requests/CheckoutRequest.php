<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'min:2', 'max:150'],
            'customer_email' => ['required', 'email:rfc', 'max:190'],
            'customer_phone' => ['required', 'string', 'min:6', 'max:40'],
            'shipping_address' => ['required', 'string', 'min:5', 'max:500'],
            'shipping_city' => ['required', 'string', 'min:2', 'max:120'],
            'shipping_postal_code' => ['required', 'string', 'min:2', 'max:32'],
            'shipping_country' => ['required', 'string', 'min:2', 'max:80'],
            'payment_method' => ['required', Rule::in(['jazzcash', 'easypaisa', 'nayapay', 'cod', 'sandbox_card'])],
            'payment_token' => ['nullable', 'string', 'max:100'],
            'sender_phone' => ['nullable', 'required_if:payment_method,jazzcash,easypaisa,nayapay', 'string', 'min:7', 'max:40'],
            'transaction_id' => ['nullable', 'required_if:payment_method,jazzcash,easypaisa,nayapay', 'string', 'min:4', 'max:100'],
            'payment_proof' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'coupon_code' => ['nullable', 'string', 'max:40'],
            'notes' => ['nullable', 'string', 'max:600'],
        ];
    }
}
