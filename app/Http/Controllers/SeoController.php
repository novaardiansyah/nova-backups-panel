<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SeoController extends Controller
{
  public function sitemap(): Response
  {
    $urls = [
      ['loc' => route('home'), 'changefreq' => 'weekly', 'priority' => '1.0'],
      ['loc' => route('downloads'), 'changefreq' => 'weekly', 'priority' => '0.9'],
      ['loc' => route('docs'), 'changefreq' => 'weekly', 'priority' => '0.9'],
      ['loc' => route('changelog'), 'changefreq' => 'weekly', 'priority' => '0.8'],
      ['loc' => route('terms.service'), 'changefreq' => 'monthly', 'priority' => '0.4'],
      ['loc' => route('privacy.policy'), 'changefreq' => 'monthly', 'priority' => '0.4'],
    ];

    $entries = array_map(static function (array $item): string {
      $loc = htmlspecialchars($item['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
      return "  <url>\n"
        . "    <loc>{$loc}</loc>\n"
        . "    <changefreq>{$item['changefreq']}</changefreq>\n"
        . "    <priority>{$item['priority']}</priority>\n"
        . '  </url>';
    }, $urls);

    $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
      . "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n"
      . implode("\n", $entries) . "\n"
      . "</urlset>\n";

    return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
  }

  public function robots(): Response
  {
    $lines = [
      'User-agent: *',
      'Allow: /',
      'Allow: /downloads',
      'Allow: /docs',
      'Allow: /changelog',
      'Allow: /terms-of-service',
      'Allow: /privacy-policy',
      'Disallow: /client',
      'Disallow: /login',
      'Disallow: /register',
      'Disallow: /forgot-password',
      'Disallow: /reset-password',
      'Disallow: /verify-email',
      'Disallow: /onboarding',
      'Disallow: /auth/',
      'Disallow: /google/',
      '',
      'Sitemap: ' . route('sitemap'),
    ];

    return response(implode("\n", $lines) . "\n", 200, ['Content-Type' => 'text/plain; charset=utf-8']);
  }
}
