<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Services\SeoService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

class SitemapController extends Controller
{
    protected SeoService $seoService;

    public function __construct(SeoService $seoService)
    {
        $this->seoService = $seoService;
    }

    /**
     * Generate dynamic XML sitemap
     */
    public function index(): Response
    {
        $baseUrl = 'https://onestallcargo.com';
        $entries = $this->seoService->getSitemapEntries();
        $urls = [];
        $seenLocs = [];

        $addUrl = function (string $loc, string $lastmod, string $changefreq, string $priority) use (&$urls, &$seenLocs) {
            $normalized = rtrim($loc, '/');
            if ($normalized === '') {
                $normalized = 'https://onestallcargo.com';
            }
            if (isset($seenLocs[$normalized])) {
                return;
            }
            $seenLocs[$normalized] = true;
            $urls[] = [
                'loc' => $normalized,
                'lastmod' => $lastmod,
                'changefreq' => $changefreq,
                'priority' => $priority,
            ];
        };

        foreach ($entries as $key => $meta) {
            if ($key === 'home') {
                $loc = $baseUrl;
            } elseif (Route::has($key)) {
                $loc = route($key);
            } else {
                continue;
            }

            // Normalise to https://onestallcargo.com
            $loc = preg_replace('#^https?://[^/]+#', $baseUrl, $loc);

            $addUrl(
                $loc,
                date('Y-m-d'),
                $meta['changefreq'] ?? 'weekly',
                number_format((float)($meta['priority'] ?? 0.7), 1, '.', '')
            );
        }

        // Add verified location pages (deduplicated)
        $locations = ['delhi-ncr', 'lucknow-up'];
        foreach ($locations as $locSlug) {
            $addUrl($baseUrl . '/locations/' . $locSlug, date('Y-m-d'), 'weekly', '0.8');
        }

        // Add serviceability check & blog index (deduplicated)
        $addUrl($baseUrl . '/serviceability', date('Y-m-d'), 'weekly', '0.8');
        $addUrl($baseUrl . '/blog', date('Y-m-d'), 'daily', '0.9');

        // Add dynamic blog posts if model exists and table exists
        try {
            if (class_exists(\App\Models\BlogPost::class) && \Illuminate\Support\Facades\Schema::hasTable('blog_posts')) {
                $posts = \App\Models\BlogPost::where('is_published', true)->get();
                foreach ($posts as $post) {
                    $addUrl(
                        $baseUrl . '/blog/' . $post->slug,
                        $post->updated_at ? $post->updated_at->format('Y-m-d') : date('Y-m-d'),
                        'monthly',
                        '0.8'
                    );
                }
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Sitemap dynamic blog query skipped: ' . $e->getMessage());
        }

        // Build XML
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . "\n";
        $xml .= '        xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"' . "\n";
        $xml .= '        xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">' . "\n";

        foreach ($urls as $u) {
            $xml .= "    <url>\n";
            $xml .= "        <loc>" . htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
            $xml .= "        <lastmod>" . $u['lastmod'] . "</lastmod>\n";
            $xml .= "        <changefreq>" . $u['changefreq'] . "</changefreq>\n";
            $xml .= "        <priority>" . $u['priority'] . "</priority>\n";
            $xml .= "    </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
            'X-Robots-Tag' => 'noindex, follow', // Do not index the sitemap itself as a webpage
        ]);
    }
}
