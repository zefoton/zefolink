<?php

namespace App\Support;

use App\Models\ActivityLog;
use App\Models\LoginLog;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Central writer for the login/activity audit trail.
 *
 * Logging is best-effort on purpose — a failing INSERT must never break the
 * request that triggered it. IP addresses are anonymized (last octet/segment
 * zeroed) to match the click-analytics privacy rules.
 */
class ActivityLogger
{
    /**
     * Append an activity entry.
     *
     * @param  array<string, mixed>  $metadata
     */
    public static function log(
        ?User $user,
        string $action,
        ?string $description = null,
        array $metadata = [],
        ?string $actorType = null
    ): void {
        $actorType ??= $user?->isAdmin() ? ActivityLog::ACTOR_ADMIN : ActivityLog::ACTOR_USER;
        if ($actorType === ActivityLog::ACTOR_SYSTEM) {
            $user = null;
        }

        try {
            ActivityLog::create([
                'user_id' => $user?->id,
                'actor_type' => $actorType,
                'action' => \Illuminate\Support\Str::limit($action, 64, ''),
                'description' => $description ? \Illuminate\Support\Str::limit($description, 255, '') : null,
                'metadata' => $metadata ?: null,
                'ip_address' => IpAnonymizer::anonymize((string) request()->ip()),
            ]);
        } catch (\Throwable) {
            // never let the audit trail break the request
        }
    }

    /**
     * Record a successful login for the given user.
     */
    public static function login(User $user, Request $request): void
    {
        try {
            LoginLog::create([
                'user_id' => $user->id,
                'email' => $user->email,
                'ip_address' => IpAnonymizer::anonymize((string) $request->ip()),
                'user_agent' => \Illuminate\Support\Str::limit((string) $request->userAgent(), 255, ''),
                'status' => LoginLog::STATUS_SUCCESS,
            ]);
        } catch (\Throwable) {
            // never let the audit trail break the request
        }
    }

    /**
     * Record a failed login attempt. When the account cannot be resolved the
     * identifier typed by the visitor is kept (email or username).
     */
    public static function loginFailed(?User $user, ?string $email, Request $request): void
    {
        try {
            LoginLog::create([
                'user_id' => $user?->id,
                'email' => $user?->email ?? $email,
                'ip_address' => IpAnonymizer::anonymize((string) $request->ip()),
                'user_agent' => \Illuminate\Support\Str::limit((string) $request->userAgent(), 255, ''),
                'status' => LoginLog::STATUS_FAILED,
            ]);
        } catch (\Throwable) {
            // never let the audit trail break the request
        }
    }
}