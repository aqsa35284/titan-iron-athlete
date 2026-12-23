<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Services\WishlistService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request, WishlistService $wishlistService): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = (bool) $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Invalid email address or password.']);
        }

        $request->session()->regenerate();

        $user = $request->user();
        $mergedCount = $user ? $wishlistService->mergeGuestIntoUser($user->id) : 0;

        $target = ($user && $user->isAdmin())
            ? redirect()->intended(route('admin.dashboard'))
            : redirect()->intended(route('account.orders.index'));

        if ($mergedCount > 0) {
            $label = $mergedCount === 1 ? '1 saved item' : "{$mergedCount} saved items";

            return $target->with('success', "Welcome back! {$label} from your guest wishlist were merged into your account.");
        }

        return $target;
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request, WishlistService $wishlistService): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'shipping_address' => $validated['shipping_address'] ?? null,
            'password' => $validated['password'],
            'role' => 'customer',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        $mergedCount = $wishlistService->mergeGuestIntoUser($user->id);
        $message = 'Welcome to Titan Iron. Your athlete store account is ready.';
        if ($mergedCount > 0) {
            $label = $mergedCount === 1 ? '1 saved item' : "{$mergedCount} saved items";
            $message .= " {$label} from your guest wishlist were merged into your account.";
        }

        return redirect()
            ->route('account.orders.index')
            ->with('success', $message);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been signed out.');
    }
}
