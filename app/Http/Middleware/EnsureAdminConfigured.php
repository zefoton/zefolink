<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminConfigured
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->is('login', 'register')) {
            return $next($request);
        }

        if (config('shortlink.admin_email') && config('shortlink.admin_password')) {
            return $next($request);
        }

        return response()->view('errors.admin-not-configured', [], 503);
    }
}
