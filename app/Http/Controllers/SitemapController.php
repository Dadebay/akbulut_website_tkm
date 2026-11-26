<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $locales = ['tk', 'ru', 'en'];
        $baseUrl = rtrim(config('app.url', 'https://akbulut.com.tm'), '/');

        $staticRoutes = [
            ['path' => '',              'changefreq' => 'weekly',  'priority' => '1.0'],
            ['path' => '/welcome',      'changefreq' => 'weekly',  'priority' => '0.9'],
            ['path' => '/products',     'changefreq' => 'monthly', 'priority' => '0.8'],
            ['path' => '/news',         'changefreq' => 'daily',   'priority' => '0.8'],
            ['path' => '/about_us',     'changefreq' => 'monthly', 'priority' => '0.7'],
            ['path' => '/turkmen-gips', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['path' => '/horses',       'changefreq' => 'monthly', 'priority' => '0.7'],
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

        $content = view('sitemap', compact('urls'))->render();

        return response($content, 200, ['Content-Type' => 'application/xml']);
    }
}
