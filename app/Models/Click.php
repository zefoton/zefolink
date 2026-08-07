<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\UsesOrderedUuids;

class Click extends Model
{
    use UsesOrderedUuids;
    protected $fillable = [
        'link_id',
        'link_type',
        'ip_address',
        'country_code',
        'country_name',
        'city',
        'device_type',
        'browser_name',
        'browser_version',
        'os_name',
        'os_version',
        'referrer_url',
        'referrer_domain',
        'user_agent',
    ];
}
