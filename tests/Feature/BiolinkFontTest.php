<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BiolinkFontTest extends TestCase
{
    use RefreshDatabase;

    protected function user(): User
    {
        $user = User::factory()->create(['username' => 'font']);
        $user->biolink()->create([
            'display_name' => 'Font Tester',
        ]);

        return $user;
    }

    public function test_public_page_uses_poppins_font(): void
    {
        $user = $this->user();

        $this->get(route('biolink.public', 'font'))
            ->assertOk()
            ->assertSee('fonts.googleapis.com/css2?family=Poppins', false);
    }

    public function test_public_page_centers_content(): void
    {
        $user = $this->user();

        $this->get(route('biolink.public', 'font'))
            ->assertOk()
            ->assertSee('items-center', false);
    }
}
