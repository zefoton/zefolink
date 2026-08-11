<?php

namespace App\Providers;

use App\Services\TurnstileService;
use App\Support\AdminNotifications;
use App\Support\SiteSettings;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(TurnstileService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share the admin-managed app name/tagline (cached in SiteSettings) with
        // every view, so the panel is the single source of truth for branding.
        View::composer('*', function (\Illuminate\View\View $view): void {
            $view->with('siteName', SiteSettings::name());
            $view->with('siteTagline', SiteSettings::tagline());
        });

        // Unread-work counters for the admin sidebar badges. Only composed on
        // the admin layout so public/dashboard pages never pay for the query.
        View::composer('components.layouts.admin', function (\Illuminate\View\View $view): void {
            $view->with('adminBadges', AdminNotifications::counts());
        });

        // `turnstile` validation rule. Fails closed when the feature is enabled;
        // passes immediately when disabled (e.g. local development, tests).
        // Registered as implicit so it also runs when the browser sends no
        // cf-turnstile-response at all (missing token == rejected when enabled).
        Validator::extendImplicit('turnstile', function (string $attribute, mixed $value): bool {
            return app(TurnstileService::class)->verify($value, request()->ip());
        }, 'Verifikasi Turnstile gagal. Muat ulang halaman lalu coba lagi.');
    }
}
