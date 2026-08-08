<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SelfHostingTest extends TestCase
{
    use RefreshDatabase;

    public function test_selfhosting_page_is_reachable(): void
    {
        $this->get(route('selfhost'))
            ->assertOk()
            ->assertSee('Self-Hosting &amp; Source Code', false)
            ->assertSee('Rp 1.499.999')
            ->assertSee('Free setup di VPS');
    }

    public function test_selfhosting_page_shows_license_disclaimer(): void
    {
        $this->get(route('selfhost'))
            ->assertOk()
            ->assertSee('Lisensi &amp; Ketentuan', false)
            ->assertSee('tidak menutup')
            ->assertSee('layanan BeznLink')
            ->assertSee('non-eksklusif')
            ->assertSee('Tidak boleh dijual kembali');
    }

    public function test_pricing_page_links_to_selfhosting_detail(): void
    {
        $this->get(route('pricing'))
            ->assertOk()
            ->assertSee('Detail &amp; Info Lisensi', false)
            ->assertSee('tidak menutup')
            ->assertSee('layanan BeznLink');
    }

    public function test_sitemap_lists_public_pages(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=utf-8')
            ->assertSee('/pricing')
            ->assertSee('/self-hosting')
            ->assertSee('/self-hosting/docs')
            ->assertSee('/docs')
            ->assertSee('urlset');
    }

    public function test_selfhosting_docs_page_is_reachable(): void
    {
        $this->get(route('selfhost.docs'))
            ->assertOk()
            ->assertSee('Dokumentasi Teknis')
            ->assertSee('Spesifikasi VPS minimum')
            ->assertSee('Port default')
            ->assertSee('Domain &amp; base URL', false)
            ->assertDontSee('git clone git@gitlab.com:bezn.project/beznlink.git');
    }

    public function test_selfhosting_page_links_to_docs(): void
    {
        $this->get(route('selfhost'))
            ->assertOk()
            ->assertSee(route('selfhost.docs'), false);
    }
}
