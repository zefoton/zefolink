<?php

namespace Tests\Feature;

use App\Models\DomainRequest;
use App\Models\Report;
use App\Models\User;
use App\Support\AdminNotifications;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNotificationBadgeTest extends TestCase
{
    use RefreshDatabase;

    protected function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'username' => 'adminbadge']);
    }

    public function test_counts_only_include_unresolved_work(): void
    {
        Report::factory()->create(['type' => 'abuse', 'status' => 'open']);
        Report::factory()->create(['type' => 'abuse', 'status' => 'reviewing']);
        Report::factory()->create(['type' => 'abuse', 'status' => 'resolved']);
        Report::factory()->create(['type' => 'bug', 'status' => 'open']);
        Report::factory()->create(['type' => 'bug', 'status' => 'resolved']);

        DomainRequest::factory()->pending()->create();
        DomainRequest::factory()->pending()->create();
        DomainRequest::factory()->accepted()->create();

        $counts = AdminNotifications::counts();

        $this->assertSame(2, $counts['reports_abuse']);
        $this->assertSame(1, $counts['reports_bug']);
        $this->assertSame(3, $counts['reports']);
        $this->assertSame(2, $counts['domain_requests']);
        $this->assertSame(5, $counts['total']);
    }

    public function test_counts_are_zero_when_nothing_is_pending(): void
    {
        $counts = AdminNotifications::counts();

        $this->assertSame(0, $counts['total']);
    }

    public function test_sidebar_renders_badge_numbers_for_admin(): void
    {
        Report::factory()->count(3)->create(['type' => 'abuse', 'status' => 'open']);
        Report::factory()->count(2)->create(['type' => 'bug', 'status' => 'open']);
        DomainRequest::factory()->count(4)->pending()->create();

        $response = $this->actingAs($this->admin())->get(route('admin.index'));

        $response->assertOk()
            ->assertSee('Laporan Penyalahgunaan')
            ->assertSee('Laporan Bug')
            ->assertSee('Req Domain')
            ->assertSee('butuh tindakan', false);
    }

    public function test_cache_is_invalidated_when_a_report_is_resolved(): void
    {
        $report = Report::factory()->create(['type' => 'abuse', 'status' => 'open']);

        $this->assertSame(1, AdminNotifications::counts()['reports_abuse']);

        $report->update(['status' => 'resolved']);

        $this->assertSame(0, AdminNotifications::counts()['reports_abuse']);
    }

    public function test_cache_is_invalidated_when_a_domain_request_is_created(): void
    {
        $this->assertSame(0, AdminNotifications::counts()['domain_requests']);

        DomainRequest::factory()->pending()->create();

        $this->assertSame(1, AdminNotifications::counts()['domain_requests']);
    }
}
