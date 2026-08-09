<?php

namespace Tests\Feature;

use App\Models\Domain;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResolveCustomDomainTest extends TestCase
{
    use RefreshDatabase;

    protected function userWithBiolink(): User
    {
        $user = User::factory()->create(['username' => 'pemilikbio']);
        $user->biolink()->create(['display_name' => 'Biolink Si Pemilik']);

        return $user;
    }

    protected function domain(string $host, ?User $owner = null, string $targetType = 'redirect', bool $verified = true): Domain
    {
        return Domain::create([
            'user_id' => $owner?->id,
            'host' => $host,
            'scheme' => 'https',
            'is_verified' => $verified,
            'is_primary' => false,
            'target_type' => $targetType,
        ]);
    }

    public function test_verified_biolink_domain_renders_biolink_at_root(): void
    {
        $user = $this->userWithBiolink();
        $this->domain('links.brand.com', $user, Domain::TARGET_BIOLINK);

        $this->get('http://links.brand.com/')
            ->assertOk()
            ->assertSee('Biolink Si Pemilik');
    }

    public function test_biolink_domain_without_biolink_redirects_to_base(): void
    {
        $user = User::factory()->create(['username' => 'pemiliktanpabio']);
        $this->domain('links.brand.com', $user, Domain::TARGET_BIOLINK);

        $this->get('http://links.brand.com/')->assertRedirect();
    }

    public function test_unverified_domain_never_serves_site(): void
    {
        $user = $this->userWithBiolink();
        $this->domain('links.brand.com', $user, Domain::TARGET_BIOLINK, verified: false);

        $this->get('http://links.brand.com/')->assertRedirect();
    }

    public function test_redirect_target_domain_does_not_serve_biolink(): void
    {
        $user = $this->userWithBiolink();
        $this->domain('links.brand.com', $user, Domain::TARGET_REDIRECT);

        $this->get('http://links.brand.com/')->assertRedirect();
    }

    public function test_unknown_host_redirects_to_base_url(): void
    {
        $this->get('http://random.example.com/')->assertRedirect();
    }

    public function test_primary_host_still_serves_public_pages(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('BeznLink');
    }
}
