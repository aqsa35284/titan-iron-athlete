<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class WishlistService
{
    private const SESSION_KEY = 'wishlist.product_ids';

    /** @var array<int>|null */
    private ?array $cachedIds = null;

    public function mergeGuestIntoUser(int $userId): int
    {
        $guestIds = session(self::SESSION_KEY, []);
        if (! is_array($guestIds) || empty($guestIds)) {
            return 0;
        }

        $mergedCount = 0;
        foreach (array_unique(array_map('intval', $guestIds)) as $gid) {
            if ($gid > 0 && Product::query()->whereKey($gid)->exists()) {
                Wishlist::firstOrCreate([
                    'user_id' => $userId,
                    'product_id' => $gid,
                ]);
                $mergedCount++;
            }
        }

        session()->forget(self::SESSION_KEY);
        $this->cachedIds = null;

        return $mergedCount;
    }

    /**
     * @return array<int>
     */
    public function productIds(): array
    {
        if ($this->cachedIds !== null) {
            return $this->cachedIds;
        }

        if (Auth::check()) {
            $userId = (int) Auth::id();
            $this->mergeGuestIntoUser($userId);

            $this->cachedIds = Wishlist::query()
                ->where('user_id', $userId)
                ->pluck('product_id')
                ->map(static fn ($id): int => (int) $id)
                ->values()
                ->all();

            return $this->cachedIds;
        }

        $ids = session(self::SESSION_KEY, []);
        $this->cachedIds = is_array($ids)
            ? array_values(array_unique(array_filter(array_map('intval', $ids), static fn ($id): bool => $id > 0)))
            : [];

        return $this->cachedIds;
    }

    public function count(): int
    {
        return count($this->productIds());
    }

    public function has(int $productId): bool
    {
        return in_array($productId, $this->productIds(), true);
    }

    /**
     * @return bool true if added, false if removed
     */
    public function toggle(Product $product): bool
    {
        $productId = (int) $product->id;
        $this->cachedIds = null;

        if (Auth::check()) {
            $userId = (int) Auth::id();
            $existing = Wishlist::query()
                ->where('user_id', $userId)
                ->where('product_id', $productId)
                ->first();

            if ($existing !== null) {
                $existing->delete();

                return false;
            }

            Wishlist::create([
                'user_id' => $userId,
                'product_id' => $productId,
            ]);

            return true;
        }

        $ids = $this->productIds();
        $this->cachedIds = null;

        if (in_array($productId, $ids, true)) {
            $ids = array_values(array_filter($ids, static fn (int $id): bool => $id !== $productId));
            session([self::SESSION_KEY => $ids]);

            return false;
        }

        $ids[] = $productId;
        session([self::SESSION_KEY => array_values(array_unique($ids))]);

        return true;
    }

    public function products(): Collection
    {
        $ids = $this->productIds();
        if (empty($ids)) {
            return collect();
        }

        return Product::query()
            ->with(['category', 'activeVariants'])
            ->withCount('approvedReviews')
            ->withAvg('approvedReviews', 'rating')
            ->where('is_active', true)
            ->whereIn('id', $ids)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }
}
