<?php

namespace Database\Seeders;

use App\Models\RomperMarqueeIndication;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MarqueeIndicationsFromExcelSeeder extends Seeder
{
    /**
     * Import Marc's Week_Marquee_8_3.xlsx picks (parsed JSON).
     *
     * @param  bool  $replace  When true, wipe existing indications first.
     */
    public function run(bool $replace = true): void
    {
        $path = database_path('seeders/data/romper-lobby/week_marquee_8_3.json');
        if (! is_file($path)) {
            $this->command?->error('Missing seed file: ' . $path);

            return;
        }

        $payload = json_decode((string) file_get_contents($path), true);
        $picks = $payload['picks'] ?? [];
        if (! is_array($picks) || $picks === []) {
            $this->command?->warn('No picks found in seed JSON.');

            return;
        }

        DB::transaction(function () use ($replace, $picks) {
            if ($replace) {
                RomperMarqueeIndication::query()->delete();
            }

            foreach ($picks as $pick) {
                RomperMarqueeIndication::create([
                    'uuid' => (string) Str::uuid(),
                    'game_date' => $pick['game_date'],
                    'slot' => strtoupper((string) ($pick['slot'] ?? '1')),
                    'capper' => (string) ($pick['capper'] ?? ''),
                    'play' => (string) ($pick['play'] ?? ''),
                    'risk' => (float) ($pick['risk'] ?? 0),
                    'potential' => (float) ($pick['potential'] ?? 0),
                    'actual' => array_key_exists('actual', $pick) && $pick['actual'] !== null
                        ? (float) $pick['actual']
                        : null,
                    'actual_note' => $pick['actual_note'] ?? null,
                    'is_win' => $pick['is_win'] ?? null,
                    'is_loss' => $pick['is_loss'] ?? null,
                ]);
            }
        });

        $this->command?->info('Imported ' . count($picks) . ' Marquee Indication picks from Week_Marquee_8_3.');
    }
}
