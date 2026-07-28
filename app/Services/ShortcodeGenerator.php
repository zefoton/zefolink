<?php

namespace App\Services;

use App\Models\Shortlink;
use Illuminate\Support\Str;

class ShortcodeGenerator
{
    /**
     * Generate a unique random short code.
     */
    public function generate(int $length = 6): string
    {
        do {
            $code = Str::lower(Str::random($length));
        } while ($this->exists($code));

        return $code;
    }

    /**
     * Check whether a short code already exists (case-insensitive).
     */
    public function exists(string $code): bool
    {
        return Shortlink::whereRaw('LOWER(short_code) = ?', [Str::lower($code)])->exists();
    }

    /**
     * Suggest available alternatives for a taken code.
     *
     * @return array<int, string>
     */
    public function suggestions(string $base, int $count = 3): array
    {
        $base = Str::lower($base);
        $suggestions = [];
        $i = 1;

        while (count($suggestions) < $count) {
            $candidate = $base.$i;
            if (! $this->exists($candidate)) {
                $suggestions[] = $candidate;
            }
            $i++;
            if ($i > 999) {
                $suggestions[] = $base.'-'.Str::lower(Str::random(4));
            }
        }

        return $suggestions;
    }

    /**
     * Reserved codes that cannot be used as custom short codes.
     *
     * @return array<int, string>
     */
    public static function reserved(): array
    {
        return [
            'dashboard', 'login', 'register', 'logout', 'password', 'pricing',
            'settings', 'profile', 'api', 'admin', 'verify-email', 'forgot-password',
            'reset-password', 'confirm-password', 'up', 'storage',
        ];
    }
}
