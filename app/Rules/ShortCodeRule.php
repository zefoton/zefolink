<?php

namespace App\Rules;

use App\Models\Shortlink;
use App\Services\ShortcodeGenerator;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Validate a short code: format, reserved application paths and
 * case-insensitive uniqueness across every link (anonymous and owned).
 * Shared by the public shortener, the dashboard and the admin panel so all
 * entry points behave identically.
 */
class ShortCodeRule implements ValidationRule
{
    public function __construct(protected ?Shortlink $ignore = null)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $value = strtolower(trim((string) $value));

        if (! preg_match('/^[a-z0-9_-]{3,50}$/', $value)) {
            $fail('Custom code hanya boleh 3-50 karakter: huruf, angka, dash (-) dan underscore (_).');

            return;
        }

        if (! preg_match('/^[a-z0-9]/', $value)) {
            $fail('Custom code harus diawali huruf atau angka.');

            return;
        }

        if (ShortcodeGenerator::isReserved($value)) {
            $fail('Custom code tersebut dipakai halaman sistem, jadi tidak bisa dipilih. Coba yang lain.');

            return;
        }

        if (app(ShortcodeGenerator::class)->exists($value, $this->ignore)) {
            $fail('Custom code tersebut sudah dipakai. Coba yang lain.');
        }
    }
}
