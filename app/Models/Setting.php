<?php

namespace App\Models;

use App\Models\Concerns\UsesOrderedUuids;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use UsesOrderedUuids;

    protected $fillable = ['key', 'value', 'type'];

    protected function casts(): array
    {
        return [
            'value' => 'json',
        ];
    }
}
