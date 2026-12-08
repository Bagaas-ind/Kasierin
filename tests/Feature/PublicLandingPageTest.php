<?php

namespace Tests\\Feature;

use Tests\\TestCase;

class PublicLandingPageTest extends TestCase
{
    public function test_homepage_is_public_and_contains_search_metadata(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Kasierin adalah aplikasi kasir', false)
            ->assertSee('name="description"', false)
            ->assertSee('rel="canonical"', false)
            ->assertSee('application/ld+json', false);
    }

    public function test_sitemap_and_crawler_rules_are_publicly_available(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('https://kasierin.ethiodeploy.app/', false);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap: https://kasierin.ethiodeploy.app/sitemap.xml', false)
            ->assertSee('Disallow: /dashboard', false);
    }
}
