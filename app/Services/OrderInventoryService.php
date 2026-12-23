<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderInventoryService
{
    public function syncInventoryForOrder(Order $order): bool
    {
        return DB::transaction(function () use ($order): bool {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()
                ->with('items')
                ->lockForUpdate()
                ->findOrFail($order->id);

            $needsRestore = $lockedOrder->shouldRestoreStock();

            if ($needsRestore && $lockedOrder->stock_restored_at === null) {
                foreach ($lockedOrder->items as $item) {
                    $product = Product::query()->lockForUpdate()->find($item->product_id);

                    if ($item->product_variant_id !== null) {
                        $variant = ProductVariant::query()->lockForUpdate()->find($item->product_variant_id);
                        if ($variant !== null) {
                            $variant->increment('stock_quantity', $item->quantity);
                            if ($product !== null) {
                                $product->update([
                                    'stock_quantity' => (int) $product->activeVariants()->sum('stock_quantity'),
                                ]);
                            }
                        }
                    } elseif ($product !== null) {
                        $product->increment('stock_quantity', $item->quantity);
                    }
                }

                $lockedOrder->update(['stock_restored_at' => now()]);

                return true;
            }

            if (! $needsRestore && $lockedOrder->stock_restored_at !== null) {
                foreach ($lockedOrder->items as $item) {
                    $product = Product::query()->lockForUpdate()->find($item->product_id);

                    if ($item->product_variant_id !== null) {
                        $variant = ProductVariant::query()->lockForUpdate()->find($item->product_variant_id);
                        if ($variant === null) {
                            continue;
                        }

                        if ($variant->stock_quantity < $item->quantity) {
                            throw ValidationException::withMessages([
                                'order_status' => "Insufficient stock to re-open order for {$item->product_name} ({$variant->name}). Available: {$variant->stock_quantity}.",
                            ]);
                        }

                        $variant->decrement('stock_quantity', $item->quantity);
                        if ($product !== null) {
                            $product->update([
                                'stock_quantity' => (int) $product->activeVariants()->sum('stock_quantity'),
                            ]);
                        }
                    } elseif ($product !== null) {
                        if ($product->stock_quantity < $item->quantity) {
                            throw ValidationException::withMessages([
                                'order_status' => "Insufficient stock to re-open order for {$item->product_name}. Available: {$product->stock_quantity}.",
                            ]);
                        }

                        $product->decrement('stock_quantity', $item->quantity);
                    }
                }

                $lockedOrder->update(['stock_restored_at' => null]);
            }

            return false;
        });
    }
}
