<?php

namespace App\Rules;

use App\Models\Shortlink;
use App\Services\ShortcodeGenerator;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Validate a short code: format, reserved codes and case-insensitive
 * uniqueness. Shared by the public shortener, the dashboard and the admin
 * panel so all entry points behave identically.
 */
class ShortCodeRule implements ValidationRule
{
    public function __construct(protected ?Shortlink $ignore = null)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $value = strtolower((string) $value);

        if (! preg_match('/^[A-Za-z0-9_-]{3,50}$/', $value)) {
            $fail('Custom code hanya boleh 3-50 karakter: huruf, angka, dash (-) dan underscore (_).');

            return;
        }

        if (in_array($value, ShortcodeGenerator::reserved(), true)) {
            $fail('Custom code tersebut dipesan sistem. Coba yang lain.');

            return;
        }

        $exists = Shortlink::query()
            ->whereRaw('LOWER(short_code) = ?', [$value])
            ->when($this->ignore, fn ($query) => $query->whereKeyNot($this->ignore->id))
            ->exists();

        if ($exists) {
            $fail('Custom code tersebut sudah dipakai. Coba yang lain.');
        }
    }
}
