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
            'username' => 'font',
            'display_name' => 'Font Tester',
            'button_style' => 'solid',
            'theme_mode' => 'dark',
        ]);

        return $user;
    }

    public function test_font_family_can_be_saved(): void
    {
        $user = $this->user();

        $this->actingAs($user)->put(route('biolink.update'), [
            'display_name' => 'Font Tester',
            'bio' => 'hai',
            'background_color' => '#0f172a',
            'button_style' => 'solid',
            'theme_mode' => 'dark',
            'font_family' => 'poppins',
        ])->assertRedirect(route('biolink.edit'));

        $this->assertSame('poppins', $user->biolink->fresh()->font_family);
    }

    public function test_font_family_rejects_unknown_values(): void
    {
        $user = $this->user();

        $this->actingAs($user)
            ->from(route('biolink.edit'))
            ->put(route('biolink.update'), [
                'display_name' => 'Font Tester',
                'background_color' => '#0f172a',
                'button_style' => 'solid',
                'theme_mode' => 'dark',
                'font_family' => 'comic-sans',
            ])
            ->assertSessionHasErrors('font_family');

        $this->assertNotSame('comic-sans', $user->biolink->fresh()->font_family);
    }

    public function test_public_page_links_google_fonts_for_poppins(): void
    {
        $user = $this->user();
        $user->biolink->update(['font_family' => 'poppins']);

        $this->get(route('biolink.public', 'font'))
            ->assertOk()
            ->assertSee('fonts.googleapis.com/css2?family=Poppins', false);
    }

    public function test_public_page_defaults_to_sans_font_without_external_link(): void
    {
        $user = $this->user();
        $user->biolink->update(['font_family' => 'sans']);

        $this->get(route('biolink.public', 'font'))
            ->assertOk()
            ->assertDontSee('fonts.googleapis.com');
    }
}
