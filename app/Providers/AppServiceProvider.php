<?php

namespace App\Providers;

use App\Models\Notifikasi;
use App\Services\Order\CartService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CartService::class);
    }

    public function boot(): void
    {
        \Carbon\Carbon::setLocale('id');

        Password::defaults(fn () => Password::min(8)->letters()->numbers());

        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)
            ->by(strtolower((string) $request->input('email')) . '|' . $request->ip()));
        RateLimiter::for('register', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));
        RateLimiter::for('midtrans', fn (Request $request) => Limit::perMinute(120)->by($request->ip()));
        RateLimiter::for('pembayaran', fn (Request $request) => Limit::perMinute(20)->by($request->user()?->id ?: $request->ip()));

        View::composer('layouts.customer', function ($view) {
            $user = auth()->user();
            $view->with([
                'cartCount' => app(CartService::class)->count(),
                'unreadCount' => $user ? Notifikasi::where('id_user', $user->id)->where('sudah_dibaca', false)->count() : 0,
            ]);
        });

        View::composer('layouts.admin', function ($view) {
            $user = auth()->user();
            $view->with([
                'adminUnreadCount' => $user ? Notifikasi::where('id_user', $user->id)->where('sudah_dibaca', false)->count() : 0,
            ]);
        });
    }
}
