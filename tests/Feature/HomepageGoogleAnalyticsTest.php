<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomepageGoogleAnalyticsTest extends TestCase
{
    public function test_public_pages_load_the_tag_once(): void
    {
        foreach (['/', '/login', '/register', '/yday', '/2mins-matrix'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            $this->assertSame(1, substr_count($html, 'googletagmanager.com/gtag/js?id=G-Y0R4PNSYS3'), $path);
        }
    }
}
