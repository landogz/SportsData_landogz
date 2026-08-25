<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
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
        {--file= : Path to the TSV}
        {--season=2026 : Season tag written on the rows}
        {--league=1 : 1 = NFL (only NFL is supported; the CFB export carries no RVNG or Date)}
        {--write : Apply; without it the command only reports}';

    protected $description = "Import Marc's authored schedule and RVNG codes into upcoming_events";

    /** Marc's four-letter codes. Several are legacy cities, matching teams.team_name. */
    private const TEAM_CODES = [
        'ARIZ' => 16, 'ATLA' => 11, 'BALT' => 22, 'BUFF' => 20, 'CARO' => 10,
        'CHIC' => 5,  'CINC' => 24, 'CLEV' => 21, 'DALL' => 3,  'DENV' => 32,
        'DETR' => 7,  'GBAY' => 6,  'HOUS' => 26, 'INDY' => 25, 'JACK' => 28,
        'KCTY' => 30, 'MIAM' => 17, 'MINN' => 8,  'NENG' => 18, 'NORL' => 9,
        'NYGN' => 4,  'NYJT' => 19, 'OAKL' => 31, 'PHIL' => 2,  'PITT' => 23,
        'SDGO' => 29, 'SEAT' => 15, 'SFRN' => 13, 'SLOU' => 14, 'TBAY' => 12,
        'TENN' => 27, 'WASH' => 1,
    ];

    public function handle(): int
    {
        $write = (bool) $this->option('write');
        $season = (string) $this->option('season');
        $league = (int) $this->option('league');

        if ($league !== 1) {
            $this->error('Only league 1 (NFL) is supported: the CFB export has no RVNG or Date column.');

            return self::FAILURE;
        }

        $file = $this->option('file');
        if (! $file || ! is_file($file)) {
            $this->error('Pass --file=<path to the TSV>.');

            return self::FAILURE;
        }

        $raw = preg_replace('/^\xEF\xBB\xBF/', '', file_get_contents($file));
        $lines = array_values(array_filter(preg_split('/\r\n|\r|\n/', $raw), fn ($l) => trim($l) !== ''));
        array_shift($lines);   // header

        $rows = [];
        $unknown = [];

        foreach ($lines as $line) {
            $c = array_map('trim', explode("\t", $line));
            if (count($c) < 5) {
                continue;
            }

            [$team, $foe, $site, $rvng, $date] = $c;

            $teamId = self::TEAM_CODES[$team] ?? null;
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

        $dist = [];
        foreach ($rows as $r) {
            $k = preg_replace('/\d+/', 'n', $r['rvng']);
            $dist[$k] = ($dist[$k] ?? 0) + 1;
        }
        ksort($dist);

        $this->line(sprintf('  parsed %d rows (%d games), RVNG %s',
            count($rows), intdiv(count($rows), 2), json_encode($dist)));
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

        DB::transaction(function () use ($rows, $season, $league) {
            // Replace anything previously generated; never touch feed rows.
            DB::table('upcoming_events')
                ->where('season', $season)->where('league', $league)
                ->where('event_id', '<', 0)
                ->delete();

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

    private function name(int $teamId): string
    {
        static $names = null;
        $names ??= DB::table('teams')->whereIn('team_id', array_values(self::TEAM_CODES))
            ->pluck('team_name', 'team_id')->toArray();

        return (string) ($names[$teamId] ?? $teamId);
    }

    /** Stable negative id per matchup+date, so re-running does not churn ids. */
    private function syntheticEventId(Carbon $when, int $a, int $b): int
    {
        $lo = min($a, $b);
        $hi = max($a, $b);

        return -((int) $when->format('ymd') * 10000 + $lo * 100 + $hi % 100);
    }
}
