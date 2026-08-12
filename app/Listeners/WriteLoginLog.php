<?php

namespace App\Listeners;

use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Auth\Events\Login;

/**
 * Writes one row into `login_logs` (success) and a matching activity summary.
 */
class WriteLoginLog
{
    public function handle(Login $event): void
    {
        $user = $event->user;

        if (! $user instanceof User) {
            return;
        }

        ActivityLogger::login($user, request());
        ActivityLogger::log($user, 'auth.login', 'Berhasil masuk ke akun');
    }
}