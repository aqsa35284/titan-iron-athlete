<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'min:2', 'max:180'],
            'slug' => ['required', 'string', 'max:200', Rule::unique('products', 'slug')->ignore($productId)],
            'sku' => ['required', 'string', 'max:80', Rule::unique('products', 'sku')->ignore($productId)],
            'short_description' => ['required', 'string', 'max:280'],
            'description' => ['required', 'string'],
            'price_dollars' => ['required', 'numeric', 'min:0.50', 'max:10000000'],
            'compare_at_price_dollars' => ['nullable', 'numeric', 'min:0.50', 'max:10000000'],
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:100000'],
            'featured_image' => ['required_without:featured_image_upload', 'nullable', 'string', 'max:255'],
            'featured_image_upload' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'gallery_uploads' => ['nullable', 'array', 'max:6'],
            'gallery_uploads.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'badge' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'variant_name' => ['nullable', 'string', 'max:120'],
            'variant_sku' => ['nullable', 'string', 'max:80', 'unique:product_variants,sku'],
            'variant_size' => ['nullable', 'string', 'max:40'],
            'variant_color' => ['nullable', 'string', 'max:60'],
            'variant_price_dollars' => ['nullable', 'numeric', 'min:0.50', 'max:10000000'],
            'variant_stock_quantity' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ];
    }
}
