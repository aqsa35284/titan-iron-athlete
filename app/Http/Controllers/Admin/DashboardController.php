<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\CoachingInquiry;
use App\Models\JourneyEntry;
use App\Models\LifestylePost;
use App\Models\Order;
use App\Models\Product;
use App\Services\AssetResolver;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(AssetResolver $assetResolver): View
    {
        return view('admin.dashboard', [
            'metrics' => [
                'revenue_cents' => (int) Order::query()->whereIn('payment_status', ['paid', 'pending_cod'])->sum('total_cents'),
                'orders_count' => Order::query()->count(),
                'pending_verification_count' => Order::query()->where('payment_status', 'pending_verification')->count(),
                'products_count' => Product::query()->count(),
                'low_stock_count' => Product::query()->where('stock_quantity', '<=', 10)->count(),
                'journey_count' => JourneyEntry::query()->count(),
                'achievements_count' => Achievement::query()->count(),
                'lifestyle_count' => LifestylePost::query()->count(),
                'new_coaching_count' => CoachingInquiry::query()->where('status', 'new')->count(),
            ],
            'recentOrders' => Order::query()->orderByDesc('placed_at')->limit(6)->get(),
            'lowStockProducts' => Product::query()->with('category')->where('stock_quantity', '<=', 15)->orderBy('stock_quantity')->limit(6)->get(),
            'assetMode' => $assetResolver->mode(),
            'heroManifest' => $assetResolver->heroManifest(),
        ]);
    }
}
