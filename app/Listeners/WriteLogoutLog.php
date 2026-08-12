<?php

namespace App\Listeners;

use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Auth\Events\Logout;

/**
 * Marks the sign-out moment in the activity trail.
 */
class WriteLogoutLog
{
    public function handle(Logout $event): void
    {
        $user = $event->user;

        if (! $user instanceof User) {
            return;
        }

        ActivityLogger::log($user, 'auth.logout', 'Keluar dari akun');
    }
}