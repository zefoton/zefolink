<?php

namespace App\Listeners;

use App\Support\ActivityLogger;
use Illuminate\Auth\Events\Failed;

/**
 * Records a failed sign-in attempt into `login_logs` (account never gets an
 * activity entry — failed attempts are only noise, not actions).
 */
class WriteFailedLoginLog
{
    public function handle(Failed $event): void
    {
        $email = $event->user?->email
            ?? $event->credentials['login']
            ?? $event->credentials['email']
            ?? null;

        ActivityLogger::loginFailed($event->user, (string) $email, request());
    }
}