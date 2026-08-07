<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\UsesOrderedUuids;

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
