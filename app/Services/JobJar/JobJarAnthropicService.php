<?php

namespace App\Services\JobJar;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class JobJarAnthropicService
{
    public function isEnabled(): bool
    {
        if (!config('job_jar.ai_enabled')) {
            return false;
        }

        return (bool) config('job_jar.anthropic_api_key');
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     */
    public function complete(string $system, array $messages): string
    {
        if (!$this->isEnabled()) {
            return $this->stubReply($messages, $system);
        }

        $url = config('job_jar.anthropic_api_url');
        $key = config('job_jar.anthropic_api_key');
        $model = config('job_jar.anthropic_model');
        $version = config('job_jar.anthropic_version');

        $payloadMessages = [];
        foreach ($messages as $m) {
            $role = $m['role'] === 'assistant' ? 'assistant' : 'user';
            $payloadMessages[] = [
                'role' => $role,
                'content' => $m['content'],
            ];
        }

        try {
            $response = Http::withHeaders([
                'x-api-key' => $key,
                'anthropic-version' => $version,
                'content-type' => 'application/json',
            ])->timeout(90)->post($url, [
                'model' => $model,
                'max_tokens' => 2048,
                'system' => $system,
                'messages' => $payloadMessages,
            ]);

            if (!$response->successful()) {
                Log::warning('JobJar Anthropic error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return "Claude’s offline for a second — your napkin still matters. "
                    . "Magic can still save the ticket by hand. Strength, Coach. "
                    . "\n\n**Magic — play to Coach:** 1) Re-try chat when the key is ready. "
                    . "2) Capture definition · goals · dates on the board. 3) Keep Daily MJR moving.";
            }

            $data = $response->json();
            $parts = $data['content'] ?? [];
            $text = '';
            foreach ($parts as $part) {
                if (($part['type'] ?? '') === 'text') {
                    $text .= $part['text'] ?? '';
                }
            }

            return trim($text) !== '' ? $text : 'Claude returned an empty reply — try once more, Coach.';
        } catch (\Throwable $e) {
            Log::warning('JobJar Anthropic exception', ['message' => $e->getMessage()]);

            return "Couldn’t reach Claude just now. You’re still in the pipe, Coach — "
                . "save the napkin and we’ll define it next pass.\n\n"
                . "**Magic — play to Coach:** Keep Daily MJR items green; park this as Wish List if needed.";
        }
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     */
    protected function stubReply(array $messages, string $system = ''): string
    {
        $last = '';
        for ($i = count($messages) - 1; $i >= 0; $i--) {
            if (($messages[$i]['role'] ?? '') === 'user') {
                $last = $messages[$i]['content'] ?? '';
                break;
            }
        }

        $snip = mb_substr(trim($last), 0, 180);
        $lower = mb_strtolower($last);

        $activeHint = '';
        if (str_contains($lower, 'active') || str_contains($lower, 'today')
            || str_contains($lower, 'daily') || str_contains($lower, 'wish')) {
            $lane = 'active';
            if (str_contains($lower, 'daily')) {
                $lane = 'daily';
            } elseif (str_contains($lower, 'wish')) {
                $lane = 'wish_list';
            }

            $lines = $this->laneTitlesFromSystem($system, $lane);
            $label = $lane === 'wish_list' ? 'Wish List' : ucfirst($lane);
            if ($lines !== []) {
                $activeHint = "\n\n**{$label} on the board:**\n- ".implode("\n- ", $lines);
            } else {
                $activeHint = "\n\nNo open **{$label}** items in the snapshot — check the board or seed Daily MJR.";
            }
        }

        return "**Claude love (offline mode)** — add `ANTHROPIC_API_KEY` to go live.\n\n"
            . "I hear you, Coach: \"{$snip}\"\n"
            . $activeHint."\n\n"
            . "**Draft note:** Capture definition · goals · dates · priority 1–5 · \$Money hypothesis. "
            . "Use Marc terms **ATS · OU · SU** when the ticket touches wagering UI.\n\n"
            . "**Magic — play to Coach:**\n"
            . "1) Save napkins onto the board (Daily / Active / Wish List).\n"
            . "2) Keep Daily MJR (2 Mins weekly + MLB through 9/30) first when shipping.\n"
            . "3) Them (visitors) first — smoother boards grow the Bus.";
    }

    /**
     * Pull open plan titles for a lane from the system snapshot JSON.
     *
     * @return list<string>
     */
    protected function laneTitlesFromSystem(string $system, string $lane): array
    {
        if ($system === '' || !preg_match('/Current open Job Jar snapshot:\s*(\[.*\])\s*$/s', $system, $m)) {
            return [];
        }

        $rows = json_decode($m[1], true);
        if (!is_array($rows)) {
            return [];
        }

        $out = [];
        foreach ($rows as $row) {
            if (($row['lane'] ?? '') !== $lane) {
                continue;
            }
            $title = trim((string) ($row['title'] ?? ''));
            if ($title === '') {
                continue;
            }
            $pri = isset($row['priority']) ? ' (P'.(int) $row['priority'].')' : '';
            $date = !empty($row['target_date']) ? ' · '.$row['target_date'] : '';
            $out[] = $title.$pri.$date;
        }

        return $out;
    }
}
