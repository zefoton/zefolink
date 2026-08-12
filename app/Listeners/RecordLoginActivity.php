<?php

namespace App\Listeners;

use App\Models\User;
use App\Support\IpAnonymizer;
use Illuminate\Auth\Events\Login;

class RecordLoginActivity
{
    /**
     * Stamp login activity on the user record.
     *
     * The previous timestamp is carried over first, so the profile page can show
     * "last login" without it always reading as the session that is starting
     * right now. The IP is anonymized (last octet zeroed) before storage, in
     * line with the click analytics privacy rules.
     */
    public function handle(Login $event): void
    {
        $user = $event->user;

        if (! $user instanceof User) {
            return;
        }

        $user->forceFill([
            'previous_login_at' => $user->last_login_at,
            'last_login_at' => now(),
            'login_count' => (int) $user->login_count + 1,
            'last_login_ip' => IpAnonymizer::anonymize(request()->ip()),
        ])->saveQuietly();
    }
}
