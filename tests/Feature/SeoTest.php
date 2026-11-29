<?php

test('sitemap.xml returns valid xml with public routes', function () {
  $response = $this->get(route('sitemap'));

  $response->assertOk();
  $response->assertHeader('Content-Type', 'application/xml; charset=utf-8');
  $response->assertSee('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', false);
  $response->assertSee(route('home'), false);
  $response->assertSee(route('terms.service'), false);
  $response->assertSee(route('privacy.policy'), false);
});

test('robots.txt allows public routes, disallows private routes, and references sitemap', function () {
  $response = $this->get(route('robots'));

  $response->assertOk();
  $response->assertHeader('Content-Type', 'text/plain; charset=utf-8');
  $response->assertSee('User-agent: *', false);
  $response->assertSee('Disallow: /client', false);
  $response->assertSee('Disallow: /login', false);
  $response->assertSee('Sitemap: ' . route('sitemap'), false);
});

test('home page includes base seo meta tags', function () {
  $response = $this->get(route('home'));

  $response->assertOk();
  $response->assertSee('<link inertia rel="canonical"', false);
  $response->assertSee('<meta inertia property="og:title"', false);
  $response->assertSee('<meta name="twitter:card" content="summary_large_image">', false);
});
