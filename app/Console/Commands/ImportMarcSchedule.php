<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Services\GameCard\ByeWeeks;
use App\Services\MarcTeamResolver;
use Illuminate\Support\Facades\DB;

/**
 * Imports Marc's authored season schedule, including his RVNG codes.
 *
 * This is the authority for a season the Don Best feed has not published yet.
 * Unlike schedule:fill-from-prior-season - which guesses next season from last
 * season's pairings - these fixtures and revenge codes are given, so they show
 * their RVNG rather than hiding it.
 *
 * Rows carry a synthetic negative event_id (the feed's are positive) and
 * is_provisional = 0. StoreUpcomingEvents still retires them once the real
 * fixture arrives, so the feed always wins in the end.
 *
 * TSV, tab separated, CR line endings:
 *   Team  Foe  Site  RVNG  Date  SU  TScore  FScore
 *   SEAT  NENG  H1   N3    09/09/26  Z  27  19
 */
class ImportMarcSchedule extends Command
{
    protected $signature = 'import:marc-schedule
        {--file= : Path to the TSV; defaults to the copy in docs/samples}
        {--season=2026 : Season tag written on the rows}
        {--league=1 : 1 = NFL, 2 = CFB}
        {--write : Apply; without it the command only reports}';

    protected $description = "Import Marc's authored schedule and RVNG codes into upcoming_events";

    /**
     * Marc's four-letter codes. Several are legacy cities - he still writes
     * OAKL and SDGO - and that is fine: the code is his shorthand, the value
     * is the live teams.team_id we resolve it to.
     *
     * OAKL and SDGO used to point at teams 31 and 29, rows the odds feed never
     * writes to, so every import put his schedule on an orphan id while the
     * feed put the played games on another. Both franchises ran at half a
     * season each, which quietly starved the situational and Four Core splits.
     * SLOU is the pattern to copy: an equally legacy code pointing at the live
     * Rams row, which is why the Rams were the one franchise never split.
     */
    private const TEAM_CODES = [
        'ARIZ' => 16, 'ATLA' => 11, 'BALT' => 22, 'BUFF' => 20, 'CARO' => 10,
        'CHIC' => 5,  'CINC' => 24, 'CLEV' => 21, 'DALL' => 3,  'DENV' => 32,
        'DETR' => 7,  'GBAY' => 6,  'HOUS' => 26, 'INDY' => 25, 'JACK' => 28,
        'KCTY' => 30, 'MIAM' => 17, 'MINN' => 8,  'NENG' => 18, 'NORL' => 9,
        'NYGN' => 4,  'NYJT' => 19, 'OAKL' => 21835, 'PHIL' => 2,  'PITT' => 23,
        'SDGO' => 14369, 'SEAT' => 15, 'SFRN' => 13, 'SLOU' => 14, 'TBAY' => 12,
        'TENN' => 27, 'WASH' => 1,
    ];

    /**
     * What Marc writes in the foe column for a week off. BYE is the pro
     * word, OPEN the college one; he asked for both to be readable.
     */
    private const BYE_FOES = ['BYE', 'OPEN'];

    public function handle(): int
    {
        $write = (bool) $this->option('write');
        $season = (string) $this->option('season');
        $league = (int) $this->option('league');

        // Default to the copies committed under docs/samples so the command
        // works on a server without anyone having to upload a file first.
        $file = $this->option('file') ?: base_path($league === 2
            ? 'docs/samples/cfb-2026/CFB_2026Schedule.txt'
            : 'docs/samples/nfl-2026/NFL_2026Schedule.txt');

        if (! is_file($file)) {
            $this->error("No schedule file at {$file}. Pass --file=/path/to.tsv");

            return self::FAILURE;
        }

        $this->line('  reading '.$file);

        if ($league === 2) {
            return $this->handleCfb($file, $season, $write);
        }

        $raw = preg_replace('/^\xEF\xBB\xBF/', '', file_get_contents($file));
        $lines = array_values(array_filter(preg_split('/\r\n|\r|\n/', $raw), fn ($l) => trim($l) !== ''));
        array_shift($lines);   // header

        $rows = [];
        $byes = [];
        $unknown = [];

        foreach ($lines as $line) {
            $c = array_map('trim', explode("\t", $line));
            if (count($c) < 5) {
                continue;
            }

            [$team, $foe, $site, $rvng, $date] = $c;

            $teamId = self::TEAM_CODES[$team] ?? null;

            // A bye row: the foe column carries his word for the week off
            // rather than an opponent. It is not a game - there is nobody to
            // pair it with and nothing to grade - so it never reaches
            // upcoming_events. It is the authored half of team_bye_weeks.
            if ($teamId && in_array(strtoupper($foe), self::BYE_FOES, true)) {
                try {
                    $when = Carbon::createFromFormat('m/d/y', $date)->startOfDay();
                } catch (\Throwable $e) {
                    $this->warn("  unparsable date '{$date}' on {$team} {$foe}");

                    continue;
                }

                $week = ByeWeeks::weekOf($when);
                $byes[$teamId.'|'.$week] = [
                    'team_id' => $teamId,
                    'week_start' => $week,
                    'row_date' => $when->toDateString(),
                    'label' => strtoupper($foe),
                    'source' => 'marc',
                ];

                continue;
            }

            $foeId = self::TEAM_CODES[$foe] ?? null;
            if (! $teamId || ! $foeId) {
                $unknown[$teamId ? $foe : $team] = true;

                continue;
            }

            try {
                $when = Carbon::createFromFormat('m/d/y', $date)->startOfDay();
            } catch (\Throwable $e) {
                $this->warn("  unparsable date '{$date}' on {$team} v {$foe}");

                continue;
            }

            $rows[] = [
                'team_id' => $teamId,
                'foe_id' => $foeId,
                // The "@" on a row belongs to the team the foe travels to, so it
                // marks a HOME game. Cards render the opponent row's team_name,
                // which is why an away side shows "@ Foe" there.
                'team_name' => (str_starts_with($site, 'H') ? '@ ' : '').$this->name($teamId),
                'rvng' => strtoupper($rvng),
                'game_date' => $when,
                'event_id' => $this->syntheticEventId($when, $teamId, $foeId),
            ];
        }

        if ($unknown) {
            $this->error('Unknown team codes: '.implode(', ', array_keys($unknown)));

            return self::FAILURE;
        }

        $byes = $this->fillByeGaps($rows, $byes);

        $dist = [];
        foreach ($rows as $r) {
            $k = preg_replace('/\d+/', 'n', $r['rvng']);
            $dist[$k] = ($dist[$k] ?? 0) + 1;
        }
        ksort($dist);

        $this->line(sprintf('  parsed %d rows (%d games), RVNG %s',
            count($rows), intdiv(count($rows), 2), json_encode($dist)));
        $this->line(sprintf('  %d bye weeks across %d teams (%d written on his rows, %d from the gaps)',
            count($byes), count(array_unique(array_column($byes, 'team_id'))),
            count(array_filter($byes, fn ($b) => $b['source'] === 'marc')),
            count(array_filter($byes, fn ($b) => $b['source'] !== 'marc'))));
        $this->line(sprintf('  dates %s .. %s',
            collect($rows)->min('game_date')->toDateString(),
            collect($rows)->max('game_date')->toDateString()));

        $existing = DB::table('upcoming_events')->where('season', $season)->where('league', $league);
        $this->line(sprintf('  existing %s rows: %d (%d from the feed, %d generated)',
            $season, (clone $existing)->count(),
            (clone $existing)->where('event_id', '>', 0)->count(),
            (clone $existing)->where('event_id', '<', 0)->count()));

        if (! $write) {
            $this->comment('Dry run — re-run with --write to apply.');

            return self::SUCCESS;
        }

        DB::transaction(function () use ($rows, $byes, $season, $league) {
            // Replace anything previously generated; never touch feed rows.
            DB::table('upcoming_events')
                ->where('season', $season)->where('league', $league)
                ->where('event_id', '<', 0)
                ->delete();

            // His file is the whole season, so it is also the whole truth
            // about which weeks are off. Everything that came from it is
            // replaced; rows bye-weeks:build derived stay where they are.
            DB::table('team_bye_weeks')
                ->where('season', $season)->where('league', $league)
                ->where('source', 'like', 'marc%')
                ->delete();

            foreach (array_chunk(array_values($byes), 200) as $chunk) {
                DB::table('team_bye_weeks')->insert(array_map(fn ($b) => $b + [
                    'league' => $league,
                    'season' => $season,
                    'created_at' => now(),
                    'updated_at' => now(),
                ], $chunk));
            }

            foreach (array_chunk($rows, 200) as $chunk) {
                DB::table('upcoming_events')->insert(array_map(fn ($r) => [
                    'event_id' => $r['event_id'],
                    'team_id' => $r['team_id'],
                    'team_name' => $r['team_name'],
                    'game_date' => $r['game_date'],
                    'season' => $season,
                    'league' => $league,
                    'rvng' => $r['rvng'],
                    'is_manual' => 1,
                    // Authored, not guessed: these keep their RVNG on the card.
                    'is_provisional' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ], $chunk));
            }
        });

        // Marc's codes are the authority, so a fixture the feed already carries
        // takes his RVNG rather than the one compute:revenge-flags derived. The
        // two disagreed on Giants/Dallas 09/13 - we had Y1/N1, he has N1/Y1 -
        // and his list wins.
        $applied = 0;
        $conflicts = 0;

        foreach ($rows as $r) {
            $feed = DB::table('upcoming_events')
                ->where('season', $season)->where('league', $league)
                ->where('team_id', $r['team_id'])
                ->where('event_id', '>', 0)
                ->whereBetween('game_date', [
                    (clone $r['game_date'])->subDays(4),
                    (clone $r['game_date'])->addDays(4),
                ])
                ->first();

            if (! $feed) {
                continue;
            }

            if ($feed->rvng !== $r['rvng']) {
                $conflicts++;
            }

            DB::table('upcoming_events')->where('id', $feed->id)
                ->update(['rvng' => $r['rvng'], 'is_manual' => 1, 'updated_at' => now()]);
            $applied++;
        }

        $this->info(sprintf('Imported %d rows for %s.', count($rows), $season));
        $this->info(sprintf('Applied his RVNG to %d feed rows (%d differed from the computed value).',
            $applied, $conflicts));

        return self::SUCCESS;
    }

    /**
     * Marc writes a bye row when he remembers to; the rest are the holes.
     *
     * His file is the complete season - all 32 teams, all 17 games - which
     * is what makes this safe to infer. A week between a team's opener and
     * their finale that they are not in is a bye, with nothing missing to
     * mistake it for. The feed cannot say the same: it is short a fixture
     * for most of the league, which is why ByeWeeks::derive() only reads a
     * team whose schedule is whole.
     *
     * Rows he wrote himself win; these only fill what he left out.
     *
     * @param  array<int,array<string,mixed>>  $rows   parsed fixtures
     * @param  array<string,array<string,mixed>>  $byes  his own bye rows
     * @return array<string,array<string,mixed>>
     */
    private function fillByeGaps(array $rows, array $byes): array
    {
        $weeks = [];        // team => [week => true]
        $slate = [];        // every week the league plays

        foreach ($rows as $r) {
            $week = ByeWeeks::weekOf($r['game_date']);
            $weeks[$r['team_id']][$week] = true;
            $slate[$week] = true;
        }

        $slate = array_keys($slate);
        sort($slate);

        foreach ($weeks as $teamId => $own) {
            $first = null;
            $last = null;
            foreach ($slate as $week) {
                if (isset($own[$week])) {
                    $first ??= $week;
                    $last = $week;
                }
            }

            foreach ($slate as $week) {
                if (isset($own[$week]) || $week < $first || $week > $last) {
                    continue;
                }

                $byes[$teamId.'|'.$week] ??= [
                    'team_id' => $teamId,
                    'week_start' => $week,
                    'row_date' => null,
                    'label' => 'BYE',
                    'source' => 'marc-gap',
                ];
            }
        }

        return $byes;
    }

    /**
     * CFB path.
     *
     * His CFB export carries Team, Foe and Site but no Date and no RVNG - the
     * columns after Site are constant placeholders. The fixtures are identical
     * to docs/samples/cfb-2026/CFB_2026Claude_schedule.txt (1,659 in each, none
     * unique to either), so dates are taken from there.
     *
     * RVNG is deliberately left null. That other file does carry codes, but
     * they break the three-year Z window, so they are not treated as authored.
     * CFB revenge stays blank until an export in the NFL file's shape arrives.
     */
    private function handleCfb(string $file, string $season, bool $write): int
    {
        $dateFile = base_path('docs/samples/cfb-2026/CFB_2026Claude_schedule.txt');
        if (! is_file($dateFile)) {
            $this->error('Missing the dated CFB file at '.$dateFile);

            return self::FAILURE;
        }

        // matchup => list of dates, from the dated file (Team, Foe, Date, ...).
        // A list, not a single value: a team can meet the same opponent twice
        // in a season, and keying on the pair alone put both fixtures on one
        // date - which then produced one event_id for two games and tripped
        // the unique key. Both files list fixtures in the same order, so the
        // nth occurrence of a pairing lines up with the nth date.
        $dates = [];
        foreach ($this->tsv($dateFile) as $c) {
            if (count($c) < 3) {
                continue;
            }
            $dates[strtoupper($c[0]).'|'.strtoupper($c[1])][] = [
                'date' => $c[2],
                'rvng' => strtoupper(trim($c[6] ?? '')),
            ];
        }

        $rows = [];
        $foeRows = [];
        $unresolved = [];
        $undated = 0;

        foreach ($this->tsv($file) as $c) {
            if (count($c) < 3) {
                continue;
            }

            [$team, $foe, $site] = $c;

            $key = strtoupper($team).'|'.strtoupper($foe);
            if (empty($dates[$key])) {
                $undated++;

                continue;
            }

            $entry = array_shift($dates[$key]);
            $date = $entry['date'];

            $teamId = MarcTeamResolver::resolve($team);
            $foeId = MarcTeamResolver::resolve($foe);
            if (! $teamId || ! $foeId) {
                $unresolved[$teamId ? $foe : $team] = true;

                continue;
            }

            try {
                $when = Carbon::createFromFormat('m/d/y', $date)->startOfDay();
            } catch (\Throwable $e) {
                $undated++;

                continue;
            }

            $eventId = $this->syntheticEventId($when, $teamId, $foeId);
            $rows[] = [
                'team_id' => $teamId,
                'team_name' => (str_starts_with($site, 'H') ? '@ ' : '').$this->name($teamId),
                'game_date' => $when,
                'rvng' => $entry['rvng'] !== '' ? $entry['rvng'] : null,
                'event_id' => $eventId,
            ];
            // Opponent companion: the other side of the matchup, under the same
            // (symmetric) event_id so the card has a row to pair against. FBS
            // foes also appear as their own "Team" line and are de-duped below;
            // FCS foes (prefixed Z, never a Team row) exist only here — without
            // this their games show a blank opponent and drop off the board.
            $foeRows[] = [
                'team_id' => $foeId,
                'team_name' => (str_starts_with($site, 'A') ? '@ ' : '').$this->name($foeId),
                'game_date' => $when,
                'rvng' => null,
                'event_id' => $eventId,
            ];
        }

        // The authored "Team" rows (with Marc's RVNG) drive the feed
        // reconciliation below; companions never carry RVNG.
        $authored = $rows;

        // Keep each team's own authored row (with its RVNG); add a companion
        // only where a side is otherwise missing — i.e. the FCS opponents.
        $have = [];
        foreach ($rows as $r) {
            $have[$r['event_id'].'|'.$r['team_id']] = true;
        }
        foreach ($foeRows as $fr) {
            $k = $fr['event_id'].'|'.$fr['team_id'];
            if (! isset($have[$k])) {
                $have[$k] = true;
                $rows[] = $fr;
            }
        }

        $this->line(sprintf('  parsed %d rows; %d had no date, %d unresolved names',
            count($rows), $undated, count($unresolved)));
        if ($unresolved) {
            $this->warn('  unresolved: '.implode(', ', array_slice(array_keys($unresolved), 0, 10)));
        }
        if ($rows) {
            $this->line(sprintf('  dates %s .. %s',
                collect($rows)->min('game_date')->toDateString(),
                collect($rows)->max('game_date')->toDateString()));
        }

        if (! $write) {
            $this->comment('Dry run — re-run with --write to apply.');

            return self::SUCCESS;
        }

        DB::transaction(function () use ($rows, $season) {
            DB::table('upcoming_events')
                ->where('season', $season)->where('league', 2)
                ->where('event_id', '<', 0)
                ->delete();

            foreach (array_chunk($rows, 200) as $chunk) {
                DB::table('upcoming_events')->insert(array_map(fn ($r) => [
                    'event_id' => $r['event_id'],
                    'team_id' => $r['team_id'],
                    'team_name' => $r['team_name'],
                    'game_date' => $r['game_date'],
                    'season' => $season,
                    'league' => 2,
                    'rvng' => $r['rvng'],
                    'is_manual' => 1,
                    'is_provisional' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ], $chunk));
            }
        });

        // Marc's codes are the authority, so a fixture the feed already carries
        // takes his RVNG rather than the one compute:revenge-flags derived, and
        // is marked is_manual so compute won't revert it on the next run. The
        // card de-dupes to the feed (real) row, so without this a played game
        // shows the feed's computed Z0 and Marc's Y/N is lost.
        $applied = 0;
        $conflicts = 0;

        foreach ($authored as $r) {
            if ($r['rvng'] === null) {
                continue;   // Marc left it blank — leave the computed value.
            }

            $feed = DB::table('upcoming_events')
                ->where('season', $season)->where('league', 2)
                ->where('team_id', $r['team_id'])
                ->where('event_id', '>', 0)
                ->whereBetween('game_date', [
                    (clone $r['game_date'])->subDays(4),
                    (clone $r['game_date'])->addDays(4),
                ])
                ->first();

            if (! $feed) {
                continue;
            }

            if ($feed->rvng !== $r['rvng']) {
                $conflicts++;
            }

            DB::table('upcoming_events')->where('id', $feed->id)
                ->update(['rvng' => $r['rvng'], 'is_manual' => 1, 'updated_at' => now()]);
            $applied++;
        }

        $this->info(sprintf('Imported %d CFB rows for %s.', count($rows), $season));
        $this->info(sprintf('Applied his RVNG to %d feed rows (%d differed from the computed value).',
            $applied, $conflicts));

        return self::SUCCESS;
    }

    /** @return list<list<string>> data rows, header dropped */
    private function tsv(string $path): array
    {
        $raw = preg_replace('/^\xEF\xBB\xBF/', '', file_get_contents($path));
        $lines = array_values(array_filter(preg_split('/\r\n|\r|\n/', $raw), fn ($l) => trim($l) !== ''));
        array_shift($lines);

        return array_map(fn ($l) => array_map('trim', explode("\t", $l)), $lines);
    }

    private function name(int $teamId): string
    {
        // Any team, not just the NFL codes: CFB draws on the whole table,
        // including FCS opponents, and a miss here would write the id as
        // the name.
        static $names = [];
        if (! array_key_exists($teamId, $names)) {
            $names[$teamId] = DB::table('teams')->where('team_id', $teamId)->value('team_name');
        }

        return (string) ($names[$teamId] ?? $teamId);
    }

    /**
     * Stable negative id per matchup+date, so re-running does not churn ids.
     *
     * Both sides of a game must land on the same value, hence the sorted pair.
     * An earlier version packed the ids arithmetically with `hi % 100`, which
     * silently collided as soon as team ids passed 99 - fine for the NFL's 32,
     * fatal for CFB's 239, where two different fixtures on one date produced
     * the same id and tripped the unique key.
     */
    private function syntheticEventId(Carbon $when, int $a, int $b): int
    {
        $lo = min($a, $b);
        $hi = max($a, $b);

        return -(crc32($when->format('Ymd')."-{$lo}-{$hi}") & 0x7FFFFFFF);
    }
}
