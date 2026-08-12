<?php

namespace App\Services;

use App\Models\Shortlink;
use App\Support\ReservedPaths;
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
        } while ($this->isTaken($code));

        return $code;
    }

    /**
     * Check whether a short code already exists (case-insensitive), across
     * every owner — anonymous links included.
     */
    public function exists(string $code, ?Shortlink $ignore = null): bool
    {
        return Shortlink::query()
            ->whereRaw('LOWER(short_code) = ?', [Str::lower($code)])
            ->when($ignore, fn ($query) => $query->whereKeyNot($ignore->getKey()))
            ->exists();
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
            if (! $this->isTaken($candidate)) {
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
     * Availability payload for the realtime check used by every create form.
     *
     * @return array{available: bool, reason?: string, message?: string, suggestions: array<int, string>}
     */
    public function availability(string $code): array
    {
        $code = Str::lower(trim($code));

        if (! preg_match('/^[a-z0-9][a-z0-9_-]{2,49}$/', $code)) {
            return [
                'available' => false,
                'reason' => 'invalid',
                'message' => 'Gunakan 3-50 karakter: huruf, angka, dash (-) atau underscore (_), diawali huruf/angka.',
                'suggestions' => [],
            ];
        }

        if (static::isReserved($code)) {
            return [
                'available' => false,
                'reason' => 'reserved',
                'message' => 'Kode ini dipakai halaman sistem dan tidak bisa dipilih.',
                'suggestions' => $this->suggestions($code),
            ];
        }

        if ($this->exists($code)) {
            return [
                'available' => false,
                'reason' => 'taken',
                'message' => 'Kode ini sudah dipakai.',
                'suggestions' => $this->suggestions($code),
            ];
        }

        return ['available' => true, 'suggestions' => []];
    }

    /**
     * Reserved codes that cannot be used as custom short codes.
     *
     * @return array<int, string>
     */
    public static function reserved(): array
    {
        return ReservedPaths::all();
    }

    /**
     * Whether a code is reserved by the application itself.
     */
    public static function isReserved(string $code): bool
    {
        return ReservedPaths::contains($code);
    }

    /**
     * Whether a code is unavailable for any reason — reserved by the app or
     * already taken by another link (anonymous or owned).
     */
    public function isTaken(string $code, ?Shortlink $ignore = null): bool
    {
        return static::isReserved($code) || $this->exists($code, $ignore);
    }
}
