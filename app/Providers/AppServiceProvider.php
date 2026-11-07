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
    public function register(): void
    {
        $this->app->singleton(TurnstileService::class);

        // Fixed Sentry Configuration
        config([
            'sentry.dsn' => 'https://e41fc9e10dcb5d13f876892e1de29397@o4512315858419712.ingest.us.sentry.io/4512391150043136',
            'sentry.sample_rate' => 1.0,
            'sentry.traces_sample_rate' => 1.0,
            'sentry.profiles_sample_rate' => 1.0,
            'sentry.enable_logs' => true,
        ]);
    }

    public function boot(): void
    {
        SiteSettings::applyMailConfig();

        // Auth listeners in app/Listeners are auto-discovered by the framework;
        // registering them here as well would fire each one twice per event.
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
