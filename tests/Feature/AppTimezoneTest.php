<?php

namespace Tests\Feature;

use Tests\TestCase;

class AppTimezoneTest extends TestCase
{
    public function test_timezone_is_configurable_from_the_environment(): void
    {
        // config/app.php used to hardcode 'UTC', so APP_TIMEZONE was ignored
        // and every displayed log time was 7 hours off for WIB admins.
        $this->assertSame(env('APP_TIMEZONE', 'UTC'), config('app.timezone'));
    }

    public function test_carbon_and_php_agree_on_the_configured_timezone(): void
    {
        $this->assertSame(config('app.timezone'), now()->timezoneName);
        $this->assertSame(config('app.timezone'), date_default_timezone_get());
    }
}
