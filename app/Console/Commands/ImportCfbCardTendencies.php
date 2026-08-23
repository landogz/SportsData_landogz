<?php

namespace App\Console\Commands;

use App\Services\CfbCardRoster;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Lifts the tendency lines that are hardcoded in the CFB 2026 card views into
 * team_situational_records, so /cfb-tendencies becomes the place they are
 * maintained instead of the blade files.
 *
 * Read-only against the views — it never edits a card. Run it before the cards
 * are rewritten to render from the database.
 */
class ImportCfbCardTendencies extends Command
{
    protected $signature = 'import:cfb-card-tendencies
                            {--write : Apply the changes; without it the command only reports}
                            {--card= : Limit to a single card, e.g. ARMY}
                            {--source-dir= : Read cards from this directory instead of the live views}';

    protected $description = 'Import hardcoded tendency lines from the CFB 2026 card views into team_situational_records';

    private const CARD_DIR = 'views/pages/sub-tables-cfb-2026';

    /** Slots the tendencies screen can hold, per group. */
    private const MAX_LINES = 6;

    public function handle(): int
    {
        $write = (bool) $this->option('write');
        $only = $this->option('card');

        $roster = CfbCardRoster::teamIds();

        $totalLines = 0;
        $totalCards = 0;
        $overflow = [];
        $noTeam = [];

        foreach ($roster as $card => $teamId) {
            if ($only && strcasecmp($card, $only) !== 0) {
                continue;
            }

            $dir = $this->option('source-dir') ?: resource_path(self::CARD_DIR);
            $file = rtrim($dir, '/\\')."/{$card}.blade.php";
            if (! is_file($file)) {
                continue;
            }

            $groups = $this->extract(file_get_contents($file));

            if (! $groups) {
                continue;
            }

            $values = [];
            $count = 0;

            foreach ($groups as $g => $lines) {
                foreach (array_values($lines) as $i => $text) {
                    if ($i >= self::MAX_LINES) {
                        $overflow[] = "$card $g";

                        break;
                    }
                    $values["tend_{$g}_line".($i + 1)] = $text;
                    $count++;
                }
            }

            if (! $values) {
                continue;
            }

            if (! $teamId) {
                $noTeam[] = $card;

                continue;
            }

            $this->line(sprintf('  %-22s %d line%s', $card, $count, $count === 1 ? '' : 's'));

            if ($this->output->isVerbose()) {
                foreach ($values as $col => $text) {
                    $this->line(sprintf('      %-18s %s', $col, $text));
                }
            }

            if ($write) {
                $values['updated_at'] = now();
                DB::table('team_situational_records')->updateOrInsert(
                    ['team_id' => $teamId, 'league' => 2],
                    $values
                );
            }

            $totalLines += $count;
            $totalCards++;
        }

        $this->newLine();
        $this->info(sprintf(
            '%s %d line%s across %d card%s.',
            $write ? 'Imported' : 'Would import',
            $totalLines, $totalLines === 1 ? '' : 's',
            $totalCards, $totalCards === 1 ? '' : 's'
        ));

        if ($overflow) {
            $this->warn('Truncated past '.self::MAX_LINES.' lines: '.implode(', ', array_unique($overflow)));
        }
        if ($noTeam) {
            $this->warn('No team id, skipped: '.implode(', ', $noTeam));
        }
        if (! $write) {
            $this->comment('Dry run — re-run with --write to apply.');
        }

        return self::SUCCESS;
    }

    /**
     * Pull the non-empty tendency lines out of each group block of a card.
     *
     * @return array<string,list<string>>  ['g1' => ['2-10 off DD…', …], …]
     */
    private function extract(string $src): array
    {
        if (! preg_match_all('#<div id="[^"]*endencies-g(\d)-data"#', $src, $m, PREG_OFFSET_CAPTURE)) {
            return [];
        }

        $groups = [];

        foreach ($m[0] as $i => [$tag, $offset]) {
            $group = 'g'.$m[1][$i][0];

            // Slice to the next group block, or to the results column that
            // follows the last one.
            $end = $m[0][$i + 1][1] ?? null;
            if ($end === null) {
                $auth = strpos($src, '@auth', $offset);
                $end = $auth !== false ? $auth : strlen($src);
            }

            $chunk = substr($src, $offset, $end - $offset);

            // The slot markup is <h6 style="height:20px;">TEXT</h6>; empty
            // slots are placeholders and must not become blank rows.
            preg_match_all('#<h6[^>]*>(.*?)</h6>#s', $chunk, $slots);

            $lines = [];
            foreach ($slots[1] as $raw) {
                $text = trim(html_entity_decode(strip_tags($raw), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $text = preg_replace('/\s+/u', ' ', $text);

                // A card that already renders from a variable has blade in the
                // slot, not literal text. Only the delimiters are safe to test
                // for: real lines contain '$' ("$ATS Loss") and '@' ("@ Tulane"),
                // so matching those would throw away genuine content.
                if ($text === '' || preg_match('/\{\{|\{!!|!!\}/', $text)) {
                    continue;
                }

                $lines[] = mb_substr($text, 0, 100);
            }

            if ($lines) {
                $groups[$group] = $lines;
            }
        }

        return $groups;
    }
}
