<?php

namespace Tests\Feature\Picks;

use App\Repositories\Picks\StorefrontCatalogueRepository;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Showing the bundled sample when the live board is empty.
 *
 * The switch exists for dev boxes between slates. It must stay off in
 * production, because these are invented plays carrying real Buy buttons -
 * so the tests that matter most here are the ones proving it is off unless
 * someone turns it on, and that a live pick always wins.
 */
class SampleWhenEmptyTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'picks.catalogue_api_active' => true,
            'picks.sdxperts_api_base' => 'https://feed.example.test',
        ]);
    }

    private function feedReturns(array $body): void
    {
        Http::fake(['*/api/get_picks' => Http::response($body, 200)]);
    }

    private function catalogue(): array
    {
        return (new StorefrontCatalogueRepository())->fetchCatalogue();
    }

    public function test_the_switch_is_off_by_default(): void
    {
        // Reads the declared default with the variable absent, rather than
        // the running value: a dev box has it switched on in .env on purpose,
        // and that must not be what decides this. What matters is that a
        // deployment setting nothing gets no sample picks.
        $keep = getenv('PICKS_SAMPLE_WHEN_EMPTY');
        putenv('PICKS_SAMPLE_WHEN_EMPTY');
        unset($_ENV['PICKS_SAMPLE_WHEN_EMPTY'], $_SERVER['PICKS_SAMPLE_WHEN_EMPTY']);

        try {
            $declared = require config_path('picks.php');

            $this->assertFalse(
                (bool) $declared['sample_when_empty'],
                'Sample picks must not appear unless someone turns them on.'
            );
        } finally {
            if ($keep !== false) {
                putenv('PICKS_SAMPLE_WHEN_EMPTY='.$keep);
                $_ENV['PICKS_SAMPLE_WHEN_EMPTY'] = $keep;
                $_SERVER['PICKS_SAMPLE_WHEN_EMPTY'] = $keep;
            }
        }
    }

    public function test_an_empty_live_board_stays_empty_when_the_switch_is_off(): void
    {
        config(['picks.sample_when_empty' => false]);
        $this->feedReturns(['picks' => []]);

        $out = $this->catalogue();

        $this->assertSame('live', $out['source']);
        $this->assertSame([], $out['picks']);
    }

    public function test_an_empty_live_board_shows_the_sample_when_the_switch_is_on(): void
    {
        config(['picks.sample_when_empty' => true]);
        $this->feedReturns(['picks' => []]);

        $out = $this->catalogue();

        $this->assertSame('sample', $out['source']);
        $this->assertNotEmpty($out['picks']);
    }

    public function test_a_live_pick_hides_the_sample_even_with_the_switch_on(): void
    {
        config(['picks.sample_when_empty' => true]);
        $this->feedReturns(['picks' => [['pick_id' => 'real-1', 'expert_name' => 'Marc']]]);

        $out = $this->catalogue();

        // One real pick is enough. The sample is for an empty board, not a
        // thin one, and must never pad a live slate.
        $this->assertSame('live', $out['source']);
        $this->assertCount(1, $out['picks']);
        $this->assertSame('real-1', $out['picks'][0]['pick_id']);
    }

    public function test_a_failing_feed_still_falls_back_regardless_of_the_switch(): void
    {
        config(['picks.sample_when_empty' => false]);
        Http::fake(['*/api/get_picks' => Http::response('nope', 500)]);

        $out = $this->catalogue();

        // That path is about the site staying up and predates this switch.
        $this->assertSame('sample', $out['source']);
        $this->assertNotEmpty($out['picks']);
    }

    public function test_the_source_says_sample_so_the_banner_can_show(): void
    {
        config(['picks.sample_when_empty' => true]);
        $this->feedReturns(['picks' => []]);

        // The board renders its warning off this value; if it ever came back
        // as 'live', fake plays would sit there with no banner at all.
        $this->assertSame('sample', $this->catalogue()['source']);
    }

    public function test_sample_lock_times_are_moved_into_the_future(): void
    {
        config(['picks.sample_when_empty' => true]);
        $this->feedReturns(['picks' => []]);

        $picks = $this->catalogue()['picks'];
        $this->assertNotEmpty($picks);

        // The dates in the fixture are whenever it was captured, so without
        // rebasing every sample pick reads as expired and the board shows
        // plays nobody can buy - which is what it did.
        foreach ($picks as $pick) {
            if (! array_key_exists('lock_time', $pick)) {
                continue;
            }

            $this->assertTrue(
                \Carbon\CarbonImmutable::parse($pick['lock_time'], 'America/New_York')->isFuture(),
                'A sample pick is already expired on arrival: '.($pick['pick_id'] ?? '?')
            );
        }
    }

    public function test_sample_picks_are_staggered_rather_than_all_at_once(): void
    {
        config(['picks.sample_when_empty' => true]);
        $this->feedReturns(['picks' => []]);

        $locks = [];
        foreach ($this->catalogue()['picks'] as $pick) {
            if (array_key_exists('lock_time', $pick)) {
                $locks[] = $pick['lock_time'];
            }
        }

        $this->assertSame(
            count($locks),
            count(array_unique($locks)),
            'Sample picks should lock at different times, not all at the same instant.'
        );
    }
}
