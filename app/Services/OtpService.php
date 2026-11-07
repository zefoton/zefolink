<?php

namespace App\Services;

use App\Models\EmailOtp;
use Illuminate\Support\Carbon;

class OtpService
{
    public const TYPE_RESET_PASSWORD = 'reset_password';
    public const TYPE_REGISTER = 'register';

    /**
     * Generate and store a 6-digit OTP code.
     */
    public function generate(string $email, string $type, ?array $payload = null, int $ttlMinutes = 15): string
    {
        $normalizedEmail = strtolower(trim($email));

        // Delete any existing OTPs of this type for this email
        EmailOtp::where('email', $normalizedEmail)
            ->where('type', $type)
            ->delete();

        $code = sprintf('%06d', random_int(100000, 999999));

        EmailOtp::create([
            'email' => $normalizedEmail,
            'code' => $code,
            'type' => $type,
            'payload' => $payload,
            'expires_at' => Carbon::now()->addMinutes($ttlMinutes),
        ]);

        \Illuminate\Support\Facades\Log::info("OTP generated for {$normalizedEmail} [{$type}]: {$code}");

        return $code;
    }

    /**
     * Verify an OTP code. Returns payload if valid, or null if invalid/expired.
     * Deletes the OTP record upon successful verification.
     */
    public function verify(string $email, string $type, string $code): ?array
    {
        $normalizedEmail = strtolower(trim($email));
        $trimmedCode = trim($code);

        $record = EmailOtp::where('email', $normalizedEmail)
            ->where('type', $type)
            ->where('code', $trimmedCode)
            ->where('expires_at', '>=', Carbon::now())
            ->first();

        if (! $record) {
            return null;
        }

        $payload = $record->payload ?? [];

        $record->delete();

        return $payload;
    }

    /**
     * Check if an active unexpired OTP was sent recently (cooldown helper).
     */
    public function canResend(string $email, string $type, int $cooldownSeconds = 60): bool
    {
        $normalizedEmail = strtolower(trim($email));

        $latest = EmailOtp::where('email', $normalizedEmail)
            ->where('type', $type)
            ->latest()
            ->first();

        if (! $latest) {
            return true;
        }

        return $latest->created_at->diffInSeconds(Carbon::now()) >= $cooldownSeconds;
    }
}
