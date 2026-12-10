<?php

namespace Tests\Unit\Picks;

use App\Console\Commands\CollectPawHolds;
use App\Services\Picks\PicksGradingService;
use ReflectionMethod;
use Tests\TestCase;

/**
 * Grading results reach this application in two vocabularies.
 *
 * The Experts app writes the long form — WIN / LOSS / PUSH / NO PLAY — and
 * the picks database carries the short one, W / L / P. Code that knows only
 * one of them does not fail; it falls through to a default and keeps running.
 * That has now caused two separate bugs:
 *
 *   - the PAW collector read outcome_wl without is_done, and would have
 *     captured real cards against rows that were not graded at all;
 *   - the public Grading Results board painted every settled W, L and P in
 *     the colour reserved for "not graded yet", because resultTone() matched
 *     only the long form.
 *
 * Both were found by reading the code. These tests exist so the third one is
 * found by running it instead.
 */
class GradingVocabularyTest extends TestCase
{
    private function tone(string $outcome): string
    {
        $m = new ReflectionMethod(PicksGradingService::class, 'resultTone');
        $m->setAccessible(true);

        return $m->invoke(app(PicksGradingService::class), $outcome);
    }

    private function collector(): CollectPawHolds
    {
        return app(CollectPawHolds::class);
    }

    private function normalise($value, ...$isDone): string
    {
        $m = new ReflectionMethod(CollectPawHolds::class, 'normalise');
        $m->setAccessible(true);

        return $m->invoke($this->collector(), $value, ...$isDone);
    }

    private function graded($value): bool
    {
        $m = new ReflectionMethod(CollectPawHolds::class, 'graded');
        $m->setAccessible(true);

        return $m->invoke($this->collector(), $value);
    }

    // -----------------------------------------------------------------
    // The grading board's colours
    // -----------------------------------------------------------------

    /** @dataProvider longFormTones */
    public function test_result_tone_maps_the_long_vocabulary(string $outcome, string $tone): void
    {
        $this->assertSame($tone, $this->tone($outcome));
    }

    public static function longFormTones(): array
    {
        return [
            'win' => ['WIN', 'win'],
            'loss' => ['LOSS', 'loss'],
            'push' => ['PUSH', 'push'],
            'no play' => ['NO PLAY', 'noplay'],
        ];
    }

    /**
     * The regression. Every one of these came back 'pending' before the fix,
     * so the board showed a settled record as though nothing had graded.
     *
     * @dataProvider shortFormTones
     */
    public function test_result_tone_maps_the_short_vocabulary(string $outcome, string $tone): void
    {
        $this->assertSame($tone, $this->tone($outcome));
    }

    public static function shortFormTones(): array
    {
        return [
            'W' => ['W', 'win'],
            'L' => ['L', 'loss'],
            'P' => ['P', 'push'],
            'N' => ['N', 'noplay'],
            'lowercase w' => ['w', 'win'],
            'padded' => [' W ', 'win'],
        ];
    }

    public function test_result_tone_falls_back_to_pending_for_anything_unknown(): void
    {
        // The default is deliberate, not an oversight: an unrecognised result
        // must look ungraded rather than claim a win or a loss.
        $this->assertSame('pending', $this->tone('PENDING'));
        $this->assertSame('pending', $this->tone(''));
        $this->assertSame('pending', $this->tone('VOID'));
        $this->assertSame('pending', $this->tone('¯\\_(ツ)_/¯'));
    }

    // -----------------------------------------------------------------
    // The collector's reading of the same results
    // -----------------------------------------------------------------

    /** @dataProvider collectorSynonyms */
    public function test_collector_normalises_both_vocabularies(string $raw, string $expected): void
    {
        // One argument: no is_done gate, just the vocabulary.
        $this->assertSame($expected, $this->normalise($raw));
    }

    public static function collectorSynonyms(): array
    {
        return [
            ['WIN', 'WIN'],
            ['W', 'WIN'],
            ['w', 'WIN'],
            [' W ', 'WIN'],
            ['LOSS', 'LOSS'],
            ['L', 'LOSS'],
            ['PUSH', 'PUSH'],
            ['P', 'PUSH'],
            ['NO PLAY', 'NO PLAY'],
            ['N', 'NO PLAY'],
            ['NOPLAY', 'NO PLAY'],
            ['NO_PLAY', 'NO PLAY'],
        ];
    }

    // -----------------------------------------------------------------
    // The is_done gate — the bug that would have charged real cards
    // -----------------------------------------------------------------

    /** @dataProvider gradedFlags */
    public function test_graded_recognises_every_form_of_yes($value, bool $expected): void
    {
        $this->assertSame($expected, $this->graded($value));
    }

    public static function gradedFlags(): array
    {
        return [
            'Y' => ['Y', true],
            'y' => ['y', true],
            '1 string' => ['1', true],
            '1 int' => [1, true],
            'YES' => ['YES', true],
            'TRUE' => ['TRUE', true],
            'bool true' => [true, true],
            'N' => ['N', false],
            '0 string' => ['0', false],
            '0 int' => [0, false],
            'empty' => ['', false],
            'null' => [null, false],
            'bool false' => [false, false],
            'nonsense' => ['maybe', false],
        ];
    }

    /**
     * The exact shape of the bug: a row carrying a WIN that has not been
     * graded. There were four such rows in the experts dev database, two of
     * them WIN. Reading the outcome alone would have captured those cards.
     */
    public function test_an_ungraded_outcome_is_pending_whatever_it_says(): void
    {
        $this->assertSame('PENDING', $this->normalise('WIN', 'N'));
        $this->assertSame('PENDING', $this->normalise('W', '0'));
        $this->assertSame('PENDING', $this->normalise('LOSS', null));
        $this->assertSame('PENDING', $this->normalise('PUSH', ''));
        $this->assertSame('PENDING', $this->normalise('P', false));
    }

    public function test_a_graded_outcome_passes_the_gate(): void
    {
        $this->assertSame('WIN', $this->normalise('WIN', 'Y'));
        $this->assertSame('WIN', $this->normalise('W', '1'));
        $this->assertSame('LOSS', $this->normalise('L', 1));
        $this->assertSame('PUSH', $this->normalise('P', true));
    }

    /**
     * P is the reason the gate has to come first. Graded it means PUSH, which
     * releases the hold; ungraded it means PENDING, which waits. Those differ
     * by whether anyone's card is touched.
     */
    public function test_p_means_push_only_once_the_row_is_graded(): void
    {
        $this->assertSame('PUSH', $this->normalise('P', 'Y'));
        $this->assertSame('PENDING', $this->normalise('P', 'N'));
    }

    // -----------------------------------------------------------------
    // The invariant that keeps the two readers in step
    // -----------------------------------------------------------------

    /**
     * Both halves of the application read the same column and must agree on
     * what it says. The collector decides whether to take money; the board
     * decides what colour to paint. A vocabulary one of them understands and
     * the other does not is precisely how both earlier bugs happened, so
     * assert the agreement rather than trusting two lists to be edited
     * together.
     */
    public function test_every_result_the_collector_understands_has_a_colour(): void
    {
        $toneFor = [
            'WIN' => 'win',
            'LOSS' => 'loss',
            'PUSH' => 'push',
            'NO PLAY' => 'noplay',
        ];

        foreach (['WIN', 'W', 'LOSS', 'L', 'PUSH', 'P', 'NO PLAY', 'N', 'NOPLAY', 'NO_PLAY'] as $raw) {
            $settled = $this->normalise($raw);

            $this->assertArrayHasKey(
                $settled,
                $toneFor,
                "The collector settles on '{$settled}' but nothing maps it to a colour."
            );

            $this->assertSame(
                $toneFor[$settled],
                $this->tone($raw),
                "The collector reads '{$raw}' as {$settled}, but the board paints it "
                .$this->tone($raw).' instead of '.$toneFor[$settled].'.'
            );
        }
    }
}
