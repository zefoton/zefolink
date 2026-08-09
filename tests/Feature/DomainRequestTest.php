<?php

namespace Tests\Feature;

use App\Mail\DomainRequestMail;
use App\Models\Domain;
use App\Models\DomainRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class DomainRequestTest extends TestCase
{
    use RefreshDatabase;

    protected function user(): User
    {
        return User::factory()->create(['username' => 'pemohondomain']);
    }

    protected function admin(): User
    {
        return User::factory()->create(['username' => 'bosreq', 'role' => 'admin']);
    }

    protected function domain(string $host, ?User $owner = null, bool $verified = false): Domain
    {
        return Domain::create([
            'user_id' => $owner?->id,
            'host' => $host,
            'scheme' => 'https',
            'is_verified' => $verified,
            'is_primary' => false,
        ]);
    }

    protected function validPayload(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Andi Pratama',
            'email' => 'andi@example.com',
            'phone' => '+62 812-3456-7890',
            'donor_name' => 'Andi Pratama',
            'requested_host' => 'links.brand.com',
            'purpose' => 'Link kampanye produk',
            'institution' => 'PT Brand Nusantara',
            'target_type' => 'redirect',
            'tos_agreed' => '1',
            'privacy_agreed' => '1',
            'donation_confirmed' => '1',
        ], $overrides);
    }

    public function test_guest_is_redirected_to_login_from_the_request_form(): void
    {
        $this->get(route('domain-requests.create'))->assertRedirect(route('login'));
    }

    public function test_user_can_submit_a_domain_request(): void
    {
        $user = $this->user();

        $this->actingAs($user)
            ->post(route('domain-requests.store'), $this->validPayload())
            ->assertRedirect(route('domain-requests.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('domain_requests', [
            'user_id' => $user->id,
            'email' => 'andi@example.com',
            'requested_host' => 'links.brand.com',
            'status' => DomainRequest::STATUS_PENDING,
            'tos_agreed' => true,
            'privacy_agreed' => true,
            'donation_confirmed' => true,
        ]);
    }

    public function test_requested_host_is_lowercased_and_validated(): void
    {
        $user = $this->user();

        $this->actingAs($user)
            ->post(route('domain-requests.store'), $this->validPayload(['requested_host' => 'LINKS.Brand.COM']))
            ->assertRedirect();

        $this->assertDatabaseHas('domain_requests', ['requested_host' => 'links.brand.com']);

        $this->actingAs($user)
            ->post(route('domain-requests.store'), $this->validPayload(['requested_host' => 'https://invalid.in']))
            ->assertSessionHasErrors('requested_host');
    }

    public function test_duplicate_host_is_rejected(): void
    {
        $user = $this->user();
        DomainRequest::factory()->for($user)->create(['requested_host' => 'links.brand.com']);

        $this->actingAs($user)
            ->post(route('domain-requests.store'), $this->validPayload(['requested_host' => 'links.brand.com']))
            ->assertSessionHasErrors('requested_host');

        $this->assertDatabaseCount('domain_requests', 1);
    }

    public function test_duplicate_host_is_rejected_case_insensitively(): void
    {
        $user = $this->user();
        DomainRequest::factory()->for($user)->create(['requested_host' => 'links.brand.com']);

        $this->actingAs($user)
            ->post(route('domain-requests.store'), $this->validPayload(['requested_host' => 'LINKS.Brand.COM']))
            ->assertSessionHasErrors('requested_host');

        $this->assertDatabaseCount('domain_requests', 1);
    }

    public function test_host_already_in_use_as_domain_is_rejected_case_insensitively(): void
    {
        $this->domain('links.brand.com');

        $this->actingAs($this->user())
            ->post(route('domain-requests.store'), $this->validPayload(['requested_host' => 'LINKS.BRAND.COM']))
            ->assertSessionHasErrors('requested_host');
    }

    public function test_user_sees_only_their_own_requests(): void
    {
        $user = $this->user();
        $other = User::factory()->create(['username' => 'pemohonlain']);
        DomainRequest::factory()->for($user)->create(['requested_host' => 'links.saya.com']);
        DomainRequest::factory()->for($other)->create(['requested_host' => 'links.lain.com']);

        $this->actingAs($user)
            ->get(route('domain-requests.index'))
            ->assertOk()
            ->assertSee('links.saya.com')
            ->assertDontSee('links.lain.com');
    }

    public function test_user_cannot_view_another_users_request(): void
    {
        $user = $this->user();
        $other = User::factory()->create(['username' => 'pemohonlain']);
        $request = DomainRequest::factory()->for($other)->create();

        $this->actingAs($user)
            ->get(route('domain-requests.show', $request))
            ->assertForbidden();
    }

    public function test_admin_can_review_requests_but_users_cannot(): void
    {
        $user = $this->user();
        DomainRequest::factory()->for($user)->create(['requested_host' => 'links.review.com']);

        $this->actingAs($user)
            ->get(route('admin.domain-requests'))
            ->assertForbidden();

        $this->actingAs($this->admin())
            ->get(route('admin.domain-requests'))
            ->assertOk()
            ->assertSee('links.review.com');
    }

    public function test_admin_accept_creates_domain_and_sends_email(): void
    {
        Mail::fake();
        $user = $this->user();
        $request = DomainRequest::factory()->for($user)->create(['requested_host' => 'links.brand.com']);

        $this->actingAs($this->admin())
            ->post(route('admin.domain-requests.accept', $request), [
                'subject' => 'Domain disetujui',
                'body' => 'Silakan verifikasi DNS.',
            ])
            ->assertRedirect(route('admin.domain-requests.show', $request));

        $this->assertDatabaseHas('domains', [
            'host' => 'links.brand.com',
            'user_id' => $user->id,
            'is_verified' => false,
        ]);

        $this->assertDatabaseHas('domain_requests', [
            'id' => $request->id,
            'status' => DomainRequest::STATUS_ACCEPTED,
        ]);

        Mail::assertSent(DomainRequestMail::class, function ($mail) {
            return $mail->subject === 'Domain disetujui';
        });
    }

    public function test_admin_cannot_review_an_already_reviewed_request(): void
    {
        $request = DomainRequest::factory()->for($this->user())->declined()->create();

        $this->actingAs($this->admin())
            ->post(route('admin.domain-requests.accept', $request), [
                'subject' => 'Domain disetujui',
                'body' => 'Silakan verifikasi DNS.',
            ])
            ->assertStatus(409);
    }

    public function test_admin_decline_marks_request_and_sends_email(): void
    {
        Mail::fake();
        $user = $this->user();
        $request = DomainRequest::factory()->for($user)->create(['requested_host' => 'links.brand.com']);

        $this->actingAs($this->admin())
            ->post(route('admin.domain-requests.decline', $request), [
                'subject' => 'Update request',
                'body' => 'Mohon maaf, belum dapat disetujui.',
            ])
            ->assertRedirect(route('admin.domain-requests.show', $request));

        $this->assertDatabaseHas('domain_requests', [
            'id' => $request->id,
            'status' => DomainRequest::STATUS_DECLINED,
        ]);

        Mail::assertSent(DomainRequestMail::class);
    }

    public function test_admin_can_delete_a_request(): void
    {
        $request = DomainRequest::factory()->for($this->user())->create();

        $this->actingAs($this->admin())
            ->delete(route('admin.domain-requests.destroy', $request))
            ->assertRedirect(route('admin.domain-requests'));

        $this->assertDatabaseMissing('domain_requests', ['id' => $request->id]);
    }

    public function test_user_can_verify_dns_after_acceptance(): void
    {
        config(['shortlink.auto_verify_domains' => true]);
        $user = $this->user();
        $domain = $this->domain('links.brand.com', $user);
        $request = DomainRequest::factory()->for($user)->accepted()->create([
            'requested_host' => 'links.brand.com',
            'domain_id' => $domain->id,
        ]);

        $this->actingAs($user)
            ->post(route('domain-requests.verify', $request))
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseHas('domain_requests', [
            'id' => $request->id,
            'status' => DomainRequest::STATUS_VERIFIED,
        ]);

        $this->assertDatabaseHas('domains', [
            'id' => $domain->id,
            'is_verified' => true,
        ]);
    }

    public function test_user_cannot_verify_without_txt_record(): void
    {
        config(['shortlink.auto_verify_domains' => false]);
        $user = $this->user();
        $domain = $this->domain('links.brand.invalid', $user);
        $request = DomainRequest::factory()->for($user)->accepted()->create([
            'requested_host' => 'links.brand.invalid',
            'domain_id' => $domain->id,
        ]);

        $this->actingAs($user)
            ->post(route('domain-requests.verify', $request))
            ->assertSessionHasErrors('host');

        $this->assertDatabaseHas('domain_requests', [
            'id' => $request->id,
            'status' => DomainRequest::STATUS_ACCEPTED,
        ]);
    }

    public function test_user_cannot_verify_a_pending_request(): void
    {
        $user = $this->user();
        $request = DomainRequest::factory()->for($user)->pending()->create();

        $this->actingAs($user)
            ->post(route('domain-requests.verify', $request))
            ->assertStatus(409);
    }

    public function test_free_user_with_verified_request_can_use_own_domain(): void
    {
        $user = $this->user();
        $domain = $this->domain('links.brand.com', $user, verified: true);
        DomainRequest::factory()->for($user)->verified()->create([
            'requested_host' => 'links.brand.com',
            'domain_id' => $domain->id,
        ]);

        $this->actingAs($user)
            ->get(route('shortlinks.create'))
            ->assertOk()
            ->assertSee('links.brand.com');

        $this->actingAs($user)
            ->post(route('shortlinks.store'), [
                'original_url' => 'https://example.com/artikel',
                'domain_id' => $domain->id,
            ])
            ->assertRedirect(route('shortlinks.index'));

        $this->assertDatabaseHas('shortlinks', [
            'user_id' => $user->id,
            'domain_id' => $domain->id,
        ]);
    }

    public function test_free_user_without_request_cannot_use_own_domain(): void
    {
        $user = $this->user();
        $domain = $this->domain('links.brand.com', $user, verified: true);

        $this->actingAs($user)
            ->post(route('shortlinks.store'), [
                'original_url' => 'https://example.com/artikel',
                'domain_id' => $domain->id,
            ])
            ->assertRedirect(route('shortlinks.index'));

        $this->assertDatabaseHas('shortlinks', [
            'user_id' => $user->id,
            'domain_id' => null,
        ]);
    }
}
