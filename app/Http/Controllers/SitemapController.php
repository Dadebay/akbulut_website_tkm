<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $locales = ['tk', 'ru', 'en'];
        $baseUrl = rtrim(config('app.url', 'https://akbulut.info'), '/');
        // Ensure https in production
        if (str_starts_with($baseUrl, 'http://localhost') || str_starts_with($baseUrl, 'http://127')) {
            $baseUrl = 'https://akbulut.info';
        }

        $staticRoutes = [
            ['path' => '',              'changefreq' => 'weekly',  'priority' => '1.0'],
            ['path' => '/welcome',      'changefreq' => 'weekly',  'priority' => '0.9'],
            ['path' => '/products',     'changefreq' => 'monthly', 'priority' => '0.8'],
            ['path' => '/news',         'changefreq' => 'daily',   'priority' => '0.8'],
            ['path' => '/about_us',     'changefreq' => 'monthly', 'priority' => '0.7'],
            ['path' => '/turkmen-gips', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['path' => '/distributor',  'changefreq' => 'monthly', 'priority' => '0.9'],
            ['path' => '/horses',       'changefreq' => 'monthly', 'priority' => '0.6'],
            ['path' => '/privacy',      'changefreq' => 'yearly',  'priority' => '0.3'],
        ];

        $horseIds = range(1, 16);
        $lastmod  = now()->toAtomString();
        $urls     = [];

        foreach ($locales as $locale) {
            foreach ($staticRoutes as $route) {
                $urls[] = [
                    'loc'        => $baseUrl . '/' . $locale . $route['path'],
                    'changefreq' => $route['changefreq'],
                    'priority'   => $route['priority'],
                    'lastmod'    => $lastmod,
                ];
            }

            foreach ($horseIds as $id) {
                $urls[] = [
                    'loc'        => $baseUrl . '/' . $locale . '/horse/' . $id,
                    'changefreq' => 'yearly',
                    'priority'   => '0.5',
                    'lastmod'    => $lastmod,
                ];
            }
        }

        // Build XML directly (avoids Blade HTML-linter issues with XML tags)
        $dom = new \DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;

        $urlset = $dom->createElement('urlset');
        $urlset->setAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $dom->appendChild($urlset);

        foreach ($urls as $url) {
            $urlEl = $dom->createElement('url');
            $urlEl->appendChild($dom->createElement('loc', htmlspecialchars($url['loc'])));
            $urlEl->appendChild($dom->createElement('lastmod', $url['lastmod']));
            $urlEl->appendChild($dom->createElement('changefreq', $url['changefreq']));
            $urlEl->appendChild($dom->createElement('priority', $url['priority']));
            $urlset->appendChild($urlEl);
        }

        return response($dom->saveXML(), 200, ['Content-Type' => 'application/xml']);
    }
}
