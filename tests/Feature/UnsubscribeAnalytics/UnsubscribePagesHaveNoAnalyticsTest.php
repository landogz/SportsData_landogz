<?php

namespace Tests\Feature\UnsubscribeAnalytics;

use App\Services\Insidescore\Checkout\RenewalNoticeOptOutService;
use Tests\TestCase;

class UnsubscribePagesHaveNoAnalyticsTest extends TestCase
{
    public function test_unsubscribe_pages_do_not_load_google_analytics(): void
    {
        $emailList = $this->get('/email/unsubscribe?'.http_build_query([
            'email' => 'fan@example.com',
            'expires' => time() + 3600,
            'token' => 'not-a-real-token',
        ]))->assertOk()->getContent();

        $renewalUrl = (new RenewalNoticeOptOutService())->unsubscribeUrl('fan@example.com');
        $renewalPath = parse_url($renewalUrl, PHP_URL_PATH).'?'.parse_url($renewalUrl, PHP_URL_QUERY);
        $renewal = $this->get($renewalPath)->assertOk()->getContent();

        foreach (['email list' => $emailList, 'insidescore renewal' => $renewal] as $label => $html) {
            $this->assertStringNotContainsString('googletagmanager.com', $html, $label);
            $this->assertStringNotContainsString('G-Y0R4PNSYS3', $html, $label);
            $this->assertStringNotContainsString('gtag(', $html, $label);
        }
    }
}
