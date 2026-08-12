<?php

namespace Tests\Feature;

use App\Models\Domain;
use App\Models\DomainRequest;
use App\Models\User;
use App\Support\DnsResolver;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

    /**
     * Bind a fake DNS resolver so verification tests never touch real DNS/network.
     */
    protected function bindDnsResolver(array $records = [], bool $reachable = false): void
    {
        $fake = new class($records, $reachable) extends DnsResolver
        {
            public function __construct(private array $fakeRecords, private bool $fakeReachable)
            {
            }

            public function records(string $host, int $type): array
            {
                return $this->fakeRecords;
            }

            public function reachesOrigin(string $host): bool
            {
                return $this->fakeReachable;
            }
        };

        $this->app->instance(DnsResolver::class, $fake);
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
            ->assertRedirect(route('user-domains.index'))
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

    public function test_user_already_owning_a_domain_cannot_request_another(): void
    {
        $user = $this->user();
        $this->domain('links.brand.com', $user);

        $this->actingAs($user)
            ->post(route('domain-requests.store'), $this->validPayload(['requested_host' => 'links.lain.com']))
            ->assertSessionHasErrors('requested_host');

        $this->assertDatabaseCount('domain_requests', 0);
    }

    public function test_user_with_pending_request_cannot_submit_another(): void
    {
        $user = $this->user();
        DomainRequest::factory()->for($user)->create(['requested_host' => 'links.brand.com']);

        $this->actingAs($user)
            ->post(route('domain-requests.store'), $this->validPayload(['requested_host' => 'links.lain.com']))
            ->assertSessionHasErrors('requested_host');

        $this->assertDatabaseCount('domain_requests', 1);
    }

    public function test_create_page_is_blocked_when_user_owns_a_domain(): void
    {
        $user = $this->user();
        $this->domain('links.brand.com', $user);

        $this->actingAs($user)
            ->get(route('domain-requests.create'))
            ->assertOk()
            ->assertDontSee('Kirim Request')
            ->assertSee('sudah memiliki 1 custom domain');
    }

    public function test_admin_domains_page_only_lists_system_domains(): void
    {
        $user = $this->user();
        $this->domain('beznlink.xyz');
        $this->domain('links.brand.com', $user);

        $this->actingAs($this->admin())
            ->get(route('admin.domains'))
            ->assertOk()
            ->assertSee('beznlink.xyz')
            ->assertDontSee('links.brand.com');
    }

    public function test_admin_domain_user_page_lists_user_domains_with_owner(): void
    {
        $user = $this->user();
        $this->domain('links.brand.com', $user, verified: true);

        $this->actingAs($this->admin())
            ->get(route('admin.domain-requests'))
            ->assertOk()
            ->assertSee('links.brand.com')
            ->assertSee($user->username);
    }

    public function test_admin_can_update_domain(): void
    {
        $user = $this->user();
        $domain = $this->domain('links.brand.com', $user);

        $this->actingAs($this->admin())
            ->put(route('admin.domains.update', $domain), [
                'host' => 'bio.brand.com',
                'scheme' => 'https',
                'user_id' => $user->id,
                'is_primary' => '0',
                'target_type' => 'biolink',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('domains', [
            'id' => $domain->id,
            'host' => 'bio.brand.com',
            'target_type' => 'biolink',
        ]);
    }

    public function test_admin_cannot_assign_a_second_domain_to_same_user(): void
    {
        $user = $this->user();
        $this->domain('links.brand.com', $user);

        $this->actingAs($this->admin())
            ->post(route('admin.domains.store'), [
                'host' => 'bio.brand.com',
                'scheme' => 'https',
                'user_id' => $user->id,
            ])
            ->assertSessionHasErrors('user_id');

        $this->assertDatabaseMissing('domains', ['host' => 'bio.brand.com']);
    }

    public function test_user_sees_only_their_own_requests(): void
    {
        $user = $this->user();
        $other = User::factory()->create(['username' => 'pemohonlain']);
        DomainRequest::factory()->for($user)->create(['requested_host' => 'links.saya.com']);
        DomainRequest::factory()->for($other)->create(['requested_host' => 'links.lain.com']);

        $this->actingAs($user)
            ->get(route('user-domains.index'))
            ->assertOk()
            ->assertSee('links.saya.com')
            ->assertDontSee('links.lain.com');
    }

    public function test_domain_requests_index_redirects_to_merged_domains_page(): void
    {
        $this->actingAs($this->user())
            ->get(route('domain-requests.index'))
            ->assertRedirect(route('user-domains.index'));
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

    public function test_admin_accept_creates_domain_and_stores_message(): void
    {
        $user = $this->user();
        $request = DomainRequest::factory()->for($user)->create(['requested_host' => 'links.brand.com']);

        $this->actingAs($this->admin())
            ->post(route('admin.domain-requests.accept', $request))
            ->assertRedirect(route('admin.domain-requests.show', $request));

        $this->assertDatabaseHas('domains', [
            'host' => 'links.brand.com',
            'user_id' => $user->id,
            'is_verified' => false,
        ]);

        $this->assertDatabaseHas('domain_requests', [
            'id' => $request->id,
            'status' => DomainRequest::STATUS_ACCEPTED,
            'mail_subject' => 'Domain links.brand.com disetujui',
        ]);
    }

    public function test_admin_accept_is_blocked_when_user_already_owns_a_domain(): void
    {
        $user = $this->user();
        $this->domain('links.brand.com', $user);
        $request = DomainRequest::factory()->for($user)->create(['requested_host' => 'links.lain.com']);

        $this->actingAs($this->admin())
            ->post(route('admin.domain-requests.accept', $request))
            ->assertSessionHasErrors('host');

        $this->assertDatabaseHas('domain_requests', [
            'id' => $request->id,
            'status' => DomainRequest::STATUS_PENDING,
        ]);
    }

    public function test_admin_cannot_review_an_already_reviewed_request(): void
    {
        $request = DomainRequest::factory()->for($this->user())->declined()->create();

        $this->actingAs($this->admin())
            ->post(route('admin.domain-requests.accept', $request))
            ->assertStatus(409);
    }

    public function test_admin_decline_marks_request_and_stores_message(): void
    {
        $user = $this->user();
        $request = DomainRequest::factory()->for($user)->create(['requested_host' => 'links.brand.com']);

        $this->actingAs($this->admin())
            ->post(route('admin.domain-requests.decline', $request))
            ->assertRedirect(route('admin.domain-requests.show', $request));

        $this->assertDatabaseHas('domain_requests', [
            'id' => $request->id,
            'status' => DomainRequest::STATUS_DECLINED,
            'mail_subject' => 'Update request custom domain',
        ]);
    }

    public function test_admin_can_delete_a_request(): void
    {
        $request = DomainRequest::factory()->for($this->user())->create();

        $this->actingAs($this->admin())
            ->delete(route('admin.domain-requests.destroy', $request))
            ->assertRedirect(route('admin.domain-requests'));

        $this->assertDatabaseMissing('domain_requests', ['id' => $request->id]);
    }

    public function test_admin_show_page_renders_ready_to_copy_message_after_review(): void
    {
        $user = $this->user();
        $admin = $this->admin();
        $request = DomainRequest::factory()->for($user)->create(['requested_host' => 'links.brand.com']);

        $this->actingAs($admin)
            ->get(route('admin.domain-requests.show', $request))
            ->assertOk()
            ->assertSee('Setujui Request')
            ->assertSee('Tolak Request')
            ->assertDontSee('Isi email');

        $this->actingAs($admin)
            ->post(route('admin.domain-requests.accept', $request));

        $this->actingAs($admin)
            ->get(route('admin.domain-requests.show', $request))
            ->assertOk()
            ->assertSee('Domain links.brand.com disetujui')
            ->assertSee('Kirim via Email')
            ->assertSee('Salin Teks');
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
        $this->bindDnsResolver(); // no DNS records, domain does not reach the origin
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

    public function test_verify_button_only_appears_when_both_dns_records_are_valid(): void
    {
        config(['shortlink.auto_verify_domains' => true]);
        $user = $this->user();
        $domain = $this->domain('links.brand.com', $user);
        $request = DomainRequest::factory()->for($user)->accepted()->create([
            'requested_host' => 'links.brand.com',
            'domain_id' => $domain->id,
        ]);

        $this->actingAs($user)
            ->get(route('domain-requests.show', $request))
            ->assertOk()
            ->assertSee('Terdeteksi')
            ->assertSee('Verifikasi Sekarang');
    }

    public function test_verify_button_hidden_until_dns_records_are_valid_globally(): void
    {
        config(['shortlink.auto_verify_domains' => false]);
        $this->bindDnsResolver(); // no DNS records, domain does not reach the origin
        $user = $this->user();
        $domain = $this->domain('links.brand.invalid', $user);
        $request = DomainRequest::factory()->for($user)->accepted()->create([
            'requested_host' => 'links.brand.invalid',
            'domain_id' => $domain->id,
        ]);

        $this->actingAs($user)
            ->get(route('domain-requests.show', $request))
            ->assertOk()
            ->assertSee('Cek Ulang Status')
            ->assertSee('Belum terdeteksi')
            ->assertDontSee('Verifikasi Sekarang');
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
