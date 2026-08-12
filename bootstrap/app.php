<?php

use App\Http\Middleware\EnsureAdminConfigured;
use App\Http\Middleware\EnsureUserDashboard;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\ResolveCustomDomain;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\TrackSiteVisit;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
            'track-visit' => TrackSiteVisit::class,
            'user-dashboard' => EnsureUserDashboard::class,
            'resolve-custom-domain' => ResolveCustomDomain::class,
            'active' => EnsureUserIsActive::class,
        ]);

        // Authenticated users hitting guest-only pages (login/register) go to
        // their own area: admins to the admin panel, everyone else to the dashboard.
        $middleware->redirectUsersTo(fn (Request $request) => $request->user()?->isAdmin()
            ? route('admin.index')
            : route('dashboard'));

        $middleware->web(prepend: [
            EnsureAdminConfigured::class,
            EnsureUserIsActive::class,
            SecurityHeaders::class,
        ]);

        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
