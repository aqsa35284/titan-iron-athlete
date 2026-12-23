<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Category;
use App\Models\CoachingInquiry;
use App\Models\Coupon;
use App\Models\JourneyEntry;
use App\Models\LifestylePost;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $paidRevenueCents = (int) Order::query()->where('payment_status', 'paid')->sum('total_cents');
        $codPendingCents = (int) Order::query()->where('payment_status', 'pending_cod')->sum('total_cents');

        $dueCoachingCount = CoachingInquiry::query()
            ->whereNotNull('follow_up_at')
            ->whereDate('follow_up_at', '<=', today())
            ->whereNotIn('status', ['enrolled', 'archived'])
            ->count();

        $lowStockProducts = Product::query()
            ->with('category')
            ->where('stock_quantity', '<=', 15)
            ->orderBy('stock_quantity')
            ->limit(5)
            ->get();

        $featuredCatalog = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'metrics' => [
                'revenue_cents' => $paidRevenueCents + $codPendingCents,
                'paid_revenue_cents' => $paidRevenueCents,
                'cod_pending_cents' => $codPendingCents,
                'orders_count' => Order::query()->count(),
                'processing_orders_count' => Order::query()->whereIn('order_status', ['confirmed', 'processing'])->count(),
                'delivered_orders_count' => Order::query()->where('order_status', 'delivered')->count(),
                'pending_verification_count' => Order::query()->where('payment_status', 'pending_verification')->count(),
                'products_count' => Product::query()->where('is_active', true)->count(),
                'featured_products_count' => Product::query()->where('is_active', true)->where('is_featured', true)->count(),
                'categories_count' => Category::query()->where('is_active', true)->count(),
                'active_coupons_count' => Coupon::query()->where('is_active', true)->count(),
                'low_stock_count' => Product::query()->where('stock_quantity', '<=', 10)->count(),
                'journey_count' => JourneyEntry::query()->count(),
                'achievements_count' => Achievement::query()->count(),
                'lifestyle_count' => LifestylePost::query()->count(),
                'featured_lifestyle_count' => LifestylePost::query()->where('is_published', true)->where('is_featured', true)->count(),
                'reviews_count' => ProductReview::query()->count(),
                'new_coaching_count' => CoachingInquiry::query()->where('status', 'new')->count(),
                'due_coaching_count' => $dueCoachingCount,
                'total_coaching_count' => CoachingInquiry::query()->count(),
            ],
            'recentOrders' => Order::query()->orderByDesc('placed_at')->limit(5)->get(),
            'recentCoaching' => CoachingInquiry::query()->orderByDesc('created_at')->limit(5)->get(),
            'lowStockProducts' => $lowStockProducts,
            'featuredCatalog' => $featuredCatalog,
        ]);
    }
}
