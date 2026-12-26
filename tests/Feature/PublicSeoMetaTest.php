<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSeoMetaTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Public marketing pages that must each carry their own title/description.
     */
    private const PAGES = ['home', 'bio', 'pricing', 'docs', 'changelog', 'contact', 'privacy', 'terms', 'report'];

    private function meta(string $html): array
    {
        preg_match('#<title>(.*?)</title>#s', $html, $title);
        preg_match('#<meta name="description" content="(.*?)"#s', $html, $desc);

        return [trim($title[1] ?? ''), trim($desc[1] ?? '')];
    }

    public function test_every_public_page_has_a_unique_title_and_description(): void
    {
        $titles = [];
        $descriptions = [];

        foreach (self::PAGES as $page) {
            [$title, $description] = $this->meta(
                $this->get(route($page))->assertOk()->getContent()
            );

            $this->assertNotSame('', $title, "Halaman {$page} tidak punya <title>.");
            $this->assertNotSame('mysrc.me', $title, "Halaman {$page} masih memakai judul fallback.");
            $this->assertNotSame('', $description, "Halaman {$page} tidak punya meta description.");

            $titles[$page] = $title;
            $descriptions[$page] = $description;
        }

        $this->assertSame(
            count($titles),
            count(array_unique($titles)),
            'Ada <title> duplikat: '.json_encode($titles, JSON_UNESCAPED_UNICODE)
        );

        $this->assertSame(
            count($descriptions),
            count(array_unique($descriptions)),
            'Ada meta description duplikat.'
        );
    }

    public function test_marketing_pages_expose_canonical_and_indexable_robots(): void
    {
        $html = $this->get(route('pricing'))->assertOk()->getContent();

        $this->assertStringContainsString('<link rel="canonical"', $html);
        $this->assertMatchesRegularExpression('#<meta name="robots" content="index,follow#', $html);
    }

    public function test_utility_pages_are_not_indexable(): void
    {
        $shortlink = \App\Models\Shortlink::create([
            'user_id' => null,
            'original_url' => 'https://example.com/target',
            'short_code' => 'seotst',
            'is_active' => true,
        ]);

        $html = $this->get('/seotst')->assertOk()->getContent();

        $this->assertStringContainsString('noindex', $html, 'Halaman splash harus noindex.');

        $html = $this->get(route('shorten.result', $shortlink))->assertOk()->getContent();

        $this->assertStringContainsString('noindex', $html, 'Halaman hasil shorten harus noindex.');
    }

    public function test_sitemap_lists_the_marketing_pages_with_lastmod(): void
    {
        $response = $this->get('/sitemap.xml')->assertOk();

        $xml = $response->getContent();

        $this->assertStringContainsString('<urlset', $xml);
        $this->assertStringContainsString('/pricing', $xml);
        $this->assertStringContainsString('/bio', $xml);
        $this->assertStringContainsString('/changelog', $xml);
        $this->assertStringContainsString('<lastmod>', $xml);
    }

    public function test_changelog_lists_release_history_and_is_linked_from_the_footer(): void
    {
        $html = $this->get(route('changelog'))->assertOk()->getContent();

        $this->assertStringContainsString('v1.4.4', $html, 'Changelog harus mencantumkan rilis terbaru v1.4.4.');
        $this->assertStringContainsString('v1.2.1', $html, 'Changelog harus mencantumkan rilis v1.2.1.');
        $this->assertStringContainsString('v1.2.0', $html, 'Changelog harus mencantumkan rilis v1.2.0.');
        $this->assertStringContainsString('v1.1.0', $html, 'Changelog harus mencantumkan rilis v1.1.0.');
        $this->assertStringContainsString('v1.0.0', $html, 'Changelog harus mencantumkan rilis v1.0.0.');
        $this->assertStringContainsString('Rilis Peluncuran', $html);

        $home = $this->get(route('home'))->assertOk()->getContent();

        $this->assertStringContainsString(route('changelog'), $home, 'Halaman utama harus menautkan halaman changelog.');
        $this->assertStringContainsString('Catatan Rilis', $home);
    }

    public function test_structured_data_declares_zefoton_project_as_publisher(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertStringContainsString('application/ld+json', $html);
        $this->assertStringContainsString('Zefoton Technologies', $html);
        $this->assertStringContainsString('WebApplication', $html);
    }

    public function test_marketing_copy_does_not_claim_country_level_analytics(): void
    {
        // GeoipService returns nulls for every routable IP (privacy-first), so
        // advertising country analytics would be a claim the system cannot keep.
        foreach (['home', 'pricing', 'docs'] as $page) {
            $html = $this->get(route($page))->assertOk()->getContent();

            $this->assertStringNotContainsStringIgnoringCase('GeoIP', $html, "Halaman {$page} menjanjikan GeoIP.");
        }
    }
}
