<?php

namespace App\Models;

use App\Models\Concerns\UsesOrderedUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteVisit extends Model
{
    use HasFactory, UsesOrderedUuids;

    protected $fillable = [
        'path',
        'referrer_domain',
        'ip_address',
        'device_type',
        'browser_name',
        'browser_version',
        'os_name',
        'os_version',
        'user_agent',
    ];
}
