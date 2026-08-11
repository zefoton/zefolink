<?php

namespace Tests\Feature;

use App\Models\Domain;
use App\Models\DomainRequest;
use App\Models\User;
use App\Support\DnsResolver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DomainDnsStatusTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['shortlink.auto_verify_domains' => false]);
    }

    /**
     * Bind a fake DNS resolver. When $reachable is null the real
     * `reachesOrigin()` is kept (so Http::fake() drives the probe); otherwise
     * reachability is forced to $reachable without any HTTP call.
     */
    protected function bindDnsResolver(array $records = [], ?bool $reachable = null): void
    {
        $fake = new class($records, $reachable) extends DnsResolver
        {
            public function __construct(private array $fakeRecords, private ?bool $fakeReachable)
            {
            }

            public function records(string $host, int $type): array
            {
                return $this->fakeRecords;
            }

            public function reachesOrigin(string $host): bool
            {
                if ($this->fakeReachable !== null) {
                    return $this->fakeReachable;
                }

                return parent::reachesOrigin($host);
            }
        };

        $this->app->instance(DnsResolver::class, $fake);
    }

    protected function userDomain(string $host): Domain
    {
        return Domain::create([
            'user_id' => User::factory()->create()->id,
            'host' => $host,
            'scheme' => 'https',
            'is_verified' => false,
            'is_primary' => false,
        ]);
    }

    protected function txtRecord(Domain $domain): array
    {
        return ['txt' => $domain->expectedTxt()];
    }

    public function test_literal_cname_to_target_counts_as_delegated(): void
    {
        $domain = $this->userDomain('links.brand.com');
        $this->bindDnsResolver([
            ['target' => $domain->cnameTarget()],
            $this->txtRecord($domain),
        ], false);

        $this->assertSame(['cname' => true, 'txt' => true], $domain->dnsStatus());
    }

    public function test_literal_cname_to_another_target_is_not_delegated(): void
    {
        $domain = $this->userDomain('links.brand.com');
        $this->bindDnsResolver([
            ['target' => 'elsewhere.example.com'],
            $this->txtRecord($domain),
        ], false);

        $this->assertSame(['cname' => false, 'txt' => true], $domain->dnsStatus());
    }

    public function test_apex_domain_serving_the_app_over_http_200_is_delegated(): void
    {
        $domain = $this->userDomain('apex-cdn.brand.com');
        $this->bindDnsResolver([$this->txtRecord($domain)]);
        Http::fake(['*' => Http::response('<html><head><link rel="stylesheet" href="/build/assets/app-x.css"></head></html>', 200)]);

        $this->assertSame(['cname' => true, 'txt' => true], $domain->dnsStatus());
    }

    public function test_unverified_domain_redirected_to_base_is_delegated(): void
    {
        $domain = $this->userDomain('unverified-cdn.brand.com');
        $this->bindDnsResolver([$this->txtRecord($domain)]);
        Http::fake(['*' => Http::response('', 302, ['Location' => config('app.url')])]);

        $this->assertSame(['cname' => true, 'txt' => true], $domain->dnsStatus());
    }

    public function test_redirect_to_a_foreign_domain_is_not_delegated(): void
    {
        $domain = $this->userDomain('foreign.brand.com');
        $this->bindDnsResolver([$this->txtRecord($domain)]);
        Http::fake(['*' => Http::response('', 302, ['Location' => 'https://evil.example/'])]);

        $this->assertSame(['cname' => false, 'txt' => true], $domain->dnsStatus());
    }

    public function test_http_200_without_app_marker_is_not_delegated(): void
    {
        $domain = $this->userDomain('parked.brand.com');
        $this->bindDnsResolver([$this->txtRecord($domain)]);
        Http::fake(['*' => Http::response('<html>Domain ini parkir</html>', 200)]);

        $this->assertSame(['cname' => false, 'txt' => true], $domain->dnsStatus());
    }

    public function test_system_domain_is_always_delegated(): void
    {
        $domain = Domain::create([
            'user_id' => null,
            'host' => 'bezn.me',
            'scheme' => 'https',
            'is_verified' => true,
            'is_primary' => true,
        ]);
        $this->bindDnsResolver([$this->txtRecord($domain)], false);

        $this->assertSame(['cname' => true, 'txt' => true], $domain->dnsStatus());
    }

    public function test_txt_ownership_record_is_required_even_when_cname_is_valid(): void
    {
        $domain = $this->userDomain('links.brand.com');
        $this->bindDnsResolver([
            ['target' => $domain->cnameTarget()],
        ], false);

        $this->assertSame(['cname' => true, 'txt' => false], $domain->dnsStatus());
    }

    public function test_proxied_apex_domain_can_be_verified_end_to_end(): void
    {
        config(['shortlink.auto_verify_domains' => false]);
        $domain = $this->userDomain('apex-cdn.brand.com');
        $this->bindDnsResolver([$this->txtRecord($domain)]);
        Http::fake(['*' => Http::response('', 302, ['Location' => config('app.url')])]);

        $user = $domain->user;
        $request = DomainRequest::factory()->for($user)->accepted()->create([
            'requested_host' => $domain->host,
            'domain_id' => $domain->id,
        ]);

        $this->actingAs($user)
            ->get(route('domain-requests.show', $request))
            ->assertOk()
            ->assertSee('Terdeteksi')
            ->assertSee('Verifikasi Sekarang');

        $this->actingAs($user)
            ->post(route('domain-requests.verify', $request))
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseHas('domains', ['id' => $domain->id, 'is_verified' => true]);
        $this->assertDatabaseHas('domain_requests', [
            'id' => $request->id,
            'status' => DomainRequest::STATUS_VERIFIED,
        ]);
    }
}
