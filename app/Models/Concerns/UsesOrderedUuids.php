<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Str;

/**
 * Use UUIDv7-style ordered UUIDs as primary keys.
 *
 * Ordered UUIDs keep rows sortable by creation time (the timestamp prefix),
 * so `orderBy('id')` still reflects insertion order — unlike random UUIDv4,
 * which would scramble dashboard lists.
 */
trait UsesOrderedUuids
{
    use HasUuids;

    public function newUniqueId(): string
    {
        return (string) Str::orderedUuid();
    }
}
