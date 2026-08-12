<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BugReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_bug_report_page_is_reachable(): void
    {
        $this->get(route('report.bug'))
            ->assertOk()
            ->assertSee('Laporkan Bug / Error')
            ->assertSee('Bagian yang bermasalah');
    }

    public function test_guest_can_submit_a_bug_report(): void
    {
        $this->post(route('report.bug.store'), [
            'category' => 'shortlink',
            'message' => 'Tautan pendek tidak mau redirect setelah dibuat.',
        ])
            ->assertRedirect(route('report.bug'));

        $this->assertDatabaseHas('reports', [
            'type' => 'bug',
            'category' => 'shortlink',
            'status' => 'open',
            'reporter_email' => null,
        ]);
    }

    public function test_bug_report_requires_valid_category_and_message(): void
    {
        $this->from(route('report.bug'))
            ->post(route('report.bug.store'), [
                'category' => 'nonsense',
                'message' => 'pendek',
            ])
            ->assertSessionHasErrors(['category', 'message']);
    }

    public function test_admin_can_filter_reports_by_type(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'username' => 'root']);
        Report::factory()->create(['type' => 'abuse', 'category' => 'phishing', 'message' => 'Tautan mencurigakan panjang']);
        Report::factory()->create(['type' => 'bug', 'category' => 'analytics', 'message' => 'Grafik analytics tidak muncul panjang']);

        $this->actingAs($admin)
            ->get(route('admin.reports').'?type=bug')
            ->assertOk()
            ->assertSee('Grafik analytics tidak muncul panjang')
            ->assertDontSee('Tautan mencurigakan panjang');
    }

    public function test_admin_can_update_bug_report_status_to_solved(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'username' => 'root2']);
        $report = Report::factory()->create(['type' => 'bug', 'status' => 'open']);

        $this->actingAs($admin)
            ->put(route('admin.reports.update', $report), ['status' => 'resolved'])
            ->assertRedirect();

        $this->assertDatabaseHas('reports', [
            'id' => $report->id,
            'status' => 'resolved',
        ]);
    }

    public function test_public_footer_links_to_bug_report(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Laporkan Bug/Error');
    }
}
