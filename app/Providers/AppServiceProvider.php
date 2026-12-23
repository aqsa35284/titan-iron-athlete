<?php

namespace App\Providers;

use App\Services\AssetResolver;
use App\Services\CartService;
use App\Services\PaymentGatewayInterface;
use App\Services\SandboxPaymentService;
use App\Services\WishlistService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(AssetResolver::class);
        $this->app->singleton(WishlistService::class);
        $this->app->bind(PaymentGatewayInterface::class, SandboxPaymentService::class);
    }

    public function boot(): void
    {
        RateLimiter::for('login', function (Request $request): Limit {
            return Limit::perMinute(10)->by($request->ip().'|'.$request->input('email'));
        });

        RateLimiter::for('checkout', function (Request $request): Limit {
            return Limit::perMinute(15)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('admin', function (Request $request): Limit {
            return Limit::perMinute(120)->by($request->user()?->id ?: $request->ip());
        });

        View::composer('*', function ($view): void {
            $view->with('assetResolver', app(AssetResolver::class));
            if (! $view->offsetExists('navCartCount')) {
                $view->with('navCartCount', app(CartService::class)->itemCount());
            }
            if (! $view->offsetExists('wishlistedProductIds')) {
                $wishlist = app(WishlistService::class);
                $ids = $wishlist->productIds();
                $view->with('wishlistedProductIds', $ids);
                $view->with('navWishlistCount', count($ids));
            }
        });
    }
}
