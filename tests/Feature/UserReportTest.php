<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserReportTest extends TestCase
{
    use RefreshDatabase;

    protected function user(): User
    {
        return User::factory()->create(['username' => 'pelapor']);
    }

    public function test_report_page_requires_auth(): void
    {
        $this->get(route('reports.index'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_their_reports_page(): void
    {
        $user = $this->user();

        $this->actingAs($user)
            ->get(route('reports.index'))
            ->assertOk()
            ->assertSee('Laporan');
    }

    public function test_authenticated_user_can_create_a_report(): void
    {
        $user = $this->user();

        $response = $this->actingAs($user)->post(route('reports.store'), [
            'reported_url' => 'mysrc.me/abc123',
            'category' => 'phishing',
            'message' => 'Tautan ini mencurigakan, mohon diperiksa.',
        ]);

        $response->assertRedirect(route('reports.index'));

        $this->assertDatabaseHas('reports', [
            'user_id' => $user->id,
            'reporter_email' => $user->email,
            'reported_url' => 'mysrc.me/abc123',
            'category' => 'phishing',
            'status' => 'open',
        ]);
    }

    public function test_user_sees_only_their_own_reports(): void
    {
        $user = $this->user();
        $other = User::factory()->create(['username' => 'lain']);

        Report::factory()->create(['user_id' => $user->id, 'reported_url' => 'mysrc.me/milik-saya']);
        Report::factory()->create(['user_id' => $other->id, 'reported_url' => 'mysrc.me/milik-orang-lain']);

        $this->actingAs($user)
            ->get(route('reports.index'))
            ->assertOk()
            ->assertSee('milik-saya')
            ->assertDontSee('milik-orang-lain');
    }

    public function test_report_validation_rejects_short_message(): void
    {
        $user = $this->user();

        $this->actingAs($user)
            ->from(route('reports.index'))
            ->post(route('reports.store'), [
                'reported_url' => 'mysrc.me/xyz',
                'category' => 'spam',
                'message' => 'pendek',
            ])
            ->assertSessionHasErrors('message');
    }

    public function test_report_status_progress_is_shown(): void
    {
        $user = $this->user();
        Report::factory()->create(['user_id' => $user->id, 'status' => 'reviewing']);

        $this->actingAs($user)
            ->get(route('reports.index'))
            ->assertOk()
            ->assertSee('Review', false);
    }
}
