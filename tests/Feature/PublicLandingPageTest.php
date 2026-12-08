<?php

namespace Tests\Feature;

use Tests\TestCase;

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

    public function test_sitemap_and_crawler_files_exist_with_expected_content(): void
    {
        $sitemap = file_get_contents(public_path('sitemap.xml'));
        $robots = file_get_contents(public_path('robots.txt'));

        $this->assertNotFalse($sitemap);
        $this->assertNotFalse($robots);
        $this->assertStringContainsString('https://kasierin.ethiodeploy.app/', $sitemap);
        $this->assertStringContainsString('Sitemap: https://kasierin.ethiodeploy.app/sitemap.xml', $robots);
        $this->assertStringContainsString('Disallow: /dashboard', $robots);
    }
}
