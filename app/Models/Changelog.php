<?php

namespace App\Models;

use App\Models\Concerns\UsesOrderedUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Changelog extends Model
{
    use HasFactory, UsesOrderedUuids;

    protected $fillable = [
        'version',
        'release_date',
        'badge',
        'is_published',
        'summary',
        'changes',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
            'is_published' => 'boolean',
            'changes' => 'array',
        ];
    }
}
