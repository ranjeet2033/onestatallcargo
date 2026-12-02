<?php

namespace Tests\Feature;

use Database\Seeders\BlogPostSeeder;
use Database\Seeders\SeoContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoAndAiIndexingTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_pages_have_complete_seo_valid_jsonld_one_h1_and_no_aggregator_terms(): void
    {
        $this->seed(SeoContentSeeder::class);
        $this->seed(BlogPostSeeder::class);

        $publicRoutes = [
            '/',
            '/services',
            '/solutions/b2c-shipping',
            '/solutions/b2b-cargo',
            '/solutions/international-shipping',
            '/solutions/quick-delivery',
            '/solutions/ecommerce-integration',
            '/platform/video-evidence',
            '/platform/ndr-management',
            '/platform/rto-management',
            '/platform/cod-settlement',
            '/platform/live-tracking',
            '/platform/awb-labels',
            '/developers',
            '/docs',
            '/pricing',
            '/franchise',
            '/track',
            '/corporate',
            '/partners',
            '/about',
            '/faq',
            '/help',
            '/contact',
            '/privacy',
            '/terms',
            '/cookies',
            '/blog',
            '/blog/how-to-choose-best-courier-service-india',
            '/locations/delhi-ncr',
            '/locations/lucknow-up',
            '/serviceability',
        ];

        foreach ($publicRoutes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200, "Failed rendering {$uri}");
            $html = $response->getContent();

            // 1. No aggregator positioning anywhere on public pages
            $this->assertStringNotContainsStringIgnoringCase('aggregator', $html, "Found 'aggregator' on {$uri}");
            $this->assertStringNotContainsStringIgnoringCase('courier aggregation', $html, "Found 'courier aggregation' on {$uri}");
            $this->assertStringNotContainsString('15+', $html, "Found '15+' carrier count on {$uri}");
            $this->assertStringNotContainsStringIgnoringCase('multi-carrier', $html, "Found 'multi-carrier' on {$uri}");
            $this->assertStringNotContainsStringIgnoringCase('multi-courier', $html, "Found 'multi-courier' on {$uri}");

            // 2. Technical Google Indexing essentials
            $this->assertMatchesRegularExpression('/<title>.+<\/title>/is', $html, "Missing <title> on {$uri}");
            $this->assertMatchesRegularExpression('/<meta name="description" content="[^"]{25,}"/i', $html, "Missing/short meta description on {$uri}");
            $this->assertStringContainsString('<link rel="canonical"', $html, "Missing canonical on {$uri}");
            $this->assertStringContainsString('hreflang="en-IN"', $html, "Missing hreflang en-IN on {$uri}");
            $this->assertStringContainsString('<meta name="robots" content="index, follow', $html, "Page {$uri} is not marked index, follow");

            // 3. Exactly 1 H1 per page
            $h1Count = preg_match_all('/<h1\b[^>]*>.*?<\/h1>/is', $html);
            $this->assertSame(1, $h1Count, "Expected exactly 1 <h1> on {$uri}, found {$h1Count}");

            // 4. Every JSON-LD block parses cleanly
            preg_match_all('/<script type="application\/ld\+json">\s*(.*?)\s*<\/script>/is', $html, $jsonMatches);
            $this->assertNotEmpty($jsonMatches[1], "Missing JSON-LD schema on {$uri}");
            foreach ($jsonMatches[1] as $rawJson) {
                $decoded = json_decode($rawJson, true);
                $this->assertIsArray($decoded, "Invalid JSON-LD block on {$uri}: " . json_last_error_msg());
            }
        }
    }

    public function test_homepage_contains_updated_brand_copy_faq_and_ai_schema(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('eCommerce Shipping & Logistics in India');
        $response->assertSee('Powering eCommerce. Built for Business Growth & Scale.');
        $response->assertSee('ANYURVA AYURVEDA PRIVATE LIMITED');
        $response->assertSee('disambiguatingDescription', false);
        $response->assertSee('SpeakableSpecification', false);
        $response->assertSee('FAQPage', false);
        $response->assertSee('hasOfferCatalog', false);
        $response->assertSee('Your Business. Your Customers. Our Commitment to Better Shipping.');
        $response->assertSee('/llms.txt', false);
        $response->assertSee('/llms-full.txt', false);
    }

    public function test_sitemap_xml_covers_all_core_pages_without_duplicates_or_broken_urls(): void
    {
        $this->seed(BlogPostSeeder::class);

        $response = $this->get('/sitemap.xml');
        $response->assertStatus(200);
        $xml = $response->getContent();

        $this->assertStringNotContainsString('platform.video-evidence', $xml);
        $this->assertStringContainsString('https://onestallcargo.com/platform/video-evidence', $xml);
        $this->assertStringContainsString('<loc>https://onestallcargo.com</loc>', $xml);
        $this->assertStringContainsString('https://onestallcargo.com/blog/how-to-choose-best-courier-service-india', $xml);

        preg_match_all('/<loc>(.*?)<\/loc>/', $xml, $matches);
        $locs = $matches[1] ?? [];
        $this->assertGreaterThanOrEqual(30, count($locs));
        $this->assertSame(count($locs), count(array_unique($locs)), 'Sitemap contains duplicate <loc> entries.');
    }

    public function test_llms_files_and_robots_txt_exist_and_clarify_brand_identity(): void
    {
        $llmsResponse = $this->get('/llms.txt');
        $llmsResponse->assertStatus(200);
        $llmsContent = $llmsResponse->getContent();
        $this->assertStringContainsString('OneStall Cargo', $llmsContent);
        $this->assertStringContainsString('ANYURVA AYURVEDA PRIVATE LIMITED', $llmsContent);
        $this->assertStringContainsString('not a standalone courier aggregator', $llmsContent);

        $llmsFullResponse = $this->get('/llms-full.txt');
        $llmsFullResponse->assertStatus(200);
        $llmsFullContent = $llmsFullResponse->getContent();
        $this->assertStringContainsString('What OneStall Cargo is NOT', $llmsFullContent);
        $this->assertStringContainsString('U21003UP2024PTC205462', $llmsFullContent);

        $robotsPath = public_path('robots.txt');
        $this->assertFileExists($robotsPath);
        $robots = file_get_contents($robotsPath);
        $this->assertStringContainsString('Sitemap: https://onestallcargo.com/sitemap.xml', $robots);
        $this->assertStringContainsString('Allow: /llms.txt', $robots);
        $this->assertStringContainsString('Allow: /llms-full.txt', $robots);
        $this->assertStringContainsString('OAI-SearchBot', $robots);
        $this->assertStringContainsString('Google-Extended', $robots);
        $this->assertStringContainsString('PerplexityBot', $robots);
    }
}
