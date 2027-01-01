<?php

namespace Tests\Feature\MorningScoreboard;

use App\Mail\BulkEmail;
use App\Services\MorningScoreboard\MorningScoreboardService;
use App\Services\RomperLobby\RomperLobbyPageService;
use App\Services\ScoreBuzz\SlateMetrics;
use App\Services\Weather\WeatherApiService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MorningScoreboardEmailTest extends TestCase
{
    private function board(): array
    {
        $group = ['label' => 'Energy', 'variant' => 'energy', 'metrics' => [['label' => 'Risk', 'value' => '$5,050', 'tone' => null]]];

        return [
            'tabs' => [
                ['id' => 'money', 'label' => 'Money', 'ready' => true, 'wheel' => 'MQ', 'groups' => [$group], 'footnote' => 'This week'],
                ['id' => '2mins', 'label' => '2 Mins', 'ready' => true, 'wheel' => '2M', 'groups' => [$group], 'recap_url' => '/yday?product=2mins'],
                ['id' => '4core', 'label' => '4 Core', 'ready' => true, 'wheel' => '4C', 'groups' => [$group]],
                ['id' => 'tendencies', 'label' => 'Tendencies', 'ready' => false, 'wheel' => '4C', 'groups' => [['metrics' => [['label' => 'ROI', 'value' => 'RESERVED']]]]],
            ],
            'featured' => [
                'name' => 'Test Capper', 'photo' => '/img/headshots/capper.png', 'odds' => '-115', 'wager_type' => 'ATS', 'line' => '-3.5',
                'result_show' => true, 'result_display' => 'W', 'result_label' => 'Won', 'result_tone' => 'won', 'url' => 'http://localhost/picks',
                'away' => ['name' => 'Bills', 'logo' => '/img/bills.png'], 'home' => ['name' => 'Chiefs', 'logo' => '/img/chiefs.png'],
            ],
            'pulses' => ['NFL' => $this->pulse()],
        ];
    }

    private function pulse(): array
    {
        return [
            'games' => 40,
            'ats' => ['record' => '19-21', 'pct' => 48],
            'su' => ['record' => '32-8', 'upsets' => 8],
            'ou' => ['record' => '23-16-1', 'pct' => 59],
            'scoring' => ['avgPoints' => 58.5, 'avgTotal' => 57],
            'streak' => ['team' => 'Georgia', 'n' => 9],
        ];
    }

    private function fragment(?array $board = null): string
    {
        return view('emails.morning-scoreboard.preview-fragment', [
            'resultsCenter' => [
                'sdx' => ['win' => 99, 'loss' => 1, 'profit' => '+50'],
                'marquee' => ['win' => 2, 'loss' => 3, 'profit' => '-130'],
                'kpis' => ['wins' => 40, 'losses' => 30, 'profit' => '+700'],
                'minutes' => ['win' => 7, 'loss' => 3, 'profit' => '+330', 'date' => '12/29', 'sport' => '2mins'],
                'core' => ['win' => 120, 'loss' => 100, 'profit' => '+800', 'label' => '4 Core 2026'],
            ],
            'romperBuzz' => ['greeting' => 'Good Morning', 'body' => "First <b>\n\nSecond"],
            'scoreboard' => $board ?? $this->board(),
        ])->render();
    }

    public function test_fragment_renders_every_section_in_order(): void
    {
        $html = $this->fragment();

        $this->assertSame(2, substr_count($html, 'ec-rr-score-card '));
        $this->assertStringContainsString('2 Mins 12/29', $html);
        $this->assertStringContainsString('4 Core 2026', $html);
        $this->assertStringContainsString('First &lt;b&gt;', $html);
        $this->assertStringContainsString('$3 for one sport or $5 for all sports', $html);

        $at = -1;
        foreach (['class="ms-col"', 'recap%20header.jpeg', 'ms-greeting', 'ms-body', '>Sports Recap<', 'Spotlight pick', 'Test Capper', 'Get today', 'Join live chat', 'class="weather-details"', '>Key Performance Indicators<', '>The Pulse<'] as $needle) {
            $next = strpos($html, $needle, $at + 1);
            $this->assertNotFalse($next, "Missing or out of order: {$needle}");
            $at = $next;
        }

        foreach (['99-1', '40-30', '-130', '>Results', '>Money<', '>Tendencies<', '$5,050', 'capper.png', '-115', '-3.5', 'Won', 'Bills', 'Chiefs', '19-21', '32-8', '23-16-1', '58.5', 'Georgia, 9 straight', '/#score-buzz', '/yday?product=2mins'] as $needle) {
            $this->assertStringContainsString($needle, $html);
        }
        $this->assertStringNotContainsString('RESERVED', $html);

        $this->assertMatchesRegularExpression('~href="https?://[^"]+/subscriptions"[^>]*>Get today&#039;s pass~', $html);
        $this->assertMatchesRegularExpression('#href="https?://[^"]+/live-chat"[^>]*>Join live chat#', $html);
        $this->assertDoesNotMatchRegularExpression('#(href|src)="https?://(localhost|127\.0\.0\.1)#', $html);
    }

    public function test_fragment_handles_missing_feeds(): void
    {
        $html = $this->fragment(['tabs' => [], 'featured' => [], 'pulses' => []]);

        $this->assertStringContainsString('Featured pick coming soon.', $html);
        $this->assertStringContainsString('No finals on the board yet', $html);
        $this->assertStringContainsString('Join live chat', $html);
        $this->assertStringContainsString('class="rme-unsub"', $html);
        $this->assertStringContainsString('PO Box 2686002, Weston, FL 33326', $html);
        $this->assertStringNotContainsString('2643 Miller Court', $html);
    }

    public function test_service_drops_placeholder_pick_and_empty_sports(): void
    {
        config(['cache.default' => 'array']);
        $lobby = $this->createMock(RomperLobbyPageService::class);
        $lobby->method('indicationTabs')->willReturn([
            ['id' => 'marquee', 'featured' => ['name' => 'Placeholder', 'pick_loaded' => false]],
            ['id' => 'money'],
        ]);
        $metrics = $this->createMock(SlateMetrics::class);
        $metrics->method('forLeague')->willReturnCallback(fn ($league) => $league === 1 ? $this->pulse() : ['games' => 0]);

        $board = (new MorningScoreboardService($lobby, $metrics))->get([]);

        $this->assertSame([], $board['featured']);
        $this->assertSame([['id' => 'money']], $board['tabs']);
        $this->assertSame(['NFL'], array_keys($board['pulses']));
    }

    public function test_send_personalizes_weather_per_recipient(): void
    {
        config(['database.connections.ms_testing' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']]);
        config(['database.default' => 'ms_testing']);
        DB::setDefaultConnection('ms_testing');
        Schema::create('email_list', function ($table) {
            $table->increments('id');
            $table->string('email');
            $table->string('name')->nullable();
            $table->string('ip_address')->nullable();
        });
        $ids = [
            DB::table('email_list')->insertGetId(['email' => 'ip@example.com', 'name' => 'Pat', 'ip_address' => '8.8.8.8']),
            DB::table('email_list')->insertGetId(['email' => 'down@example.com', 'name' => 'Sam', 'ip_address' => '1.1.1.1']),
            DB::table('email_list')->insertGetId(['email' => 'fan@example.com']),
        ];
        Storage::fake('local');
        Mail::fake();
        $this->mock(WeatherApiService::class)->shouldReceive('getCurrentWeatherByIp')->andReturnUsing(
            fn ($ip) => $ip === '8.8.8.8' ? ['tempC' => 16, 'desc' => 'sunny', 'localHour' => 8] : ['tempC' => null]
        );

        $this->withoutMiddleware()->postJson('/email-sender/send', [
            'to_ids' => $ids,
            'subject' => 'Morning',
            'template' => 'morning_scoreboard',
            'buzz_greeting' => 'Good Morning',
            'body' => $this->fragment(),
        ])->assertOk()->assertJson(['success' => true]);

        $sent = Mail::sent(BulkEmail::class)->mapWithKeys(fn (BulkEmail $m) => [$m->recipients[0] => $m]);
        $this->assertCount(3, $sent);

        $ip = $sent['ip@example.com'];
        $this->assertSame('emails.bulk-email-blank', $ip->templateView);
        $this->assertStringContainsString('>Pat</div>', $ip->emailBody);
        $this->assertStringContainsString('>16°</div>', $ip->emailBody);
        $this->assertStringContainsString('>Sunny</div>', $ip->emailBody);
        $this->assertStringContainsString('class="weather-details" style="display:block;"', $ip->emailBody);
        $this->assertStringContainsString('https://sportsdata.com/img/recap%20header.jpeg', $ip->emailBody);
        $this->assertStringNotContainsString('src="/', $ip->emailBody);

        foreach (['down@example.com', 'fan@example.com'] as $email) {
            $this->assertStringContainsString('class="weather-details" style="display:none;"', $sent[$email]->emailBody);
            $this->assertStringContainsString('class="weather-login-cta" style="display:block;text-align:center;"', $sent[$email]->emailBody);
        }

        $urls = [];
        foreach ($sent as $email => $mail) {
            $this->assertStringContainsString('PO Box 2686002, Weston, FL 33326', $mail->emailBody);
            $this->assertStringNotContainsString('2643 Miller Court', $mail->emailBody);
            $this->assertMatchesRegularExpression('/class="rme-unsub" href="https:\/\/sportsdata\.com\/email\/unsubscribe\?[^"]*email='.preg_quote(urlencode($email), '/').'/', $mail->emailBody);
            $this->assertArrayHasKey('List-Unsubscribe', $mail->mailHeaders);
            $urls[] = $mail->mailHeaders['List-Unsubscribe'];
        }
        $this->assertCount(3, array_unique($urls));
    }
}
