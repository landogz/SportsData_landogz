<?php

namespace App\Services\Picks;

use App\Repositories\Picks\PicksGradingRepository;
use App\Repositories\Picks\PicksRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Safe port of sportsdata-experts auto_generate_grading_results().
 * Skips silently when API is unreachable (e.g. localhost with private IP in api_access).
 */
class PicksSportsDataGradingService
{
    public function __construct(
        protected PicksRepository $picks,
        protected PicksGradingRepository $grading
    ) {}

    public function tryAutoGenerate(string $gradeType = 'AUTO'): void
    {
        if (! config('picks.auto_grade_on_load', true)) {
            return;
        }

        try {
            $this->autoGenerateGradingResults($gradeType);
        } catch (\Throwable $e) {
            $this->safeLog('warning', 'Picks auto-grade skipped', ['error' => $e->getMessage()]);
        }
    }

    public function autoGenerateGradingResults(string $gradeType = 'AUTO'): void
    {
        if (! $this->picks->tableExists('api_access')) {
            return;
        }

        $api = DB::connection($this->connection())
            ->table($this->picks->qualifiedTable('api_access'))
            ->where('client_name', 'SD')
            ->first();

        if (! $api || empty($api->hostname)) {
            return;
        }

        $undone = $this->grading->undonePicks();
        if ($undone === []) {
            return;
        }

        $scoresBody = $this->fetchScores($api);
        if ($scoresBody === null) {
            $refreshed = $this->refreshAccessToken($api);
            if ($refreshed) {
                $api = DB::connection($this->connection())
                    ->table($this->picks->qualifiedTable('api_access'))
                    ->where('client_name', 'SD')
                    ->first();
                $scoresBody = $this->fetchScores($api);
            }
        }

        if ($scoresBody === null || $scoresBody === '') {
            return;
        }

        if (! config('picks.run_grading_automation', false)) {
            $this->safeLog('debug', 'Picks scores fetched; grading automation disabled (set PICKS_RUN_GRADING_AUTOMATION=true to enable).', [
                'undone' => count($undone),
                'grade_type' => $gradeType,
            ]);

            return;
        }

        // Full grading_automation() port lives in experts Admin.php (~1400 lines).
        // Enable via config once ported or delegate to experts cron.
    }

    /**
     * @param  object|null  $api
     */
    private function fetchScores(?object $api): ?string
    {
        if (! $api || empty($api->access_token)) {
            return null;
        }

        $url = $this->apiUrl($api, '/api/sportsdata/scores');

        try {
            $response = Http::timeout((int) config('picks.api_timeout', 8))
                ->withHeaders([
                    'Authorization' => trim(($api->token_type ?? 'Bearer').' '.$api->access_token),
                    'Accept'        => 'application/json',
                ])
                ->get($url);

            if ($response->successful()) {
                return $response->body();
            }
        } catch (\Throwable $e) {
            $this->safeLog('debug', 'Picks scores API unreachable', ['url' => $url, 'error' => $e->getMessage()]);
        }

        return null;
    }

    /**
     * @param  object  $api
     */
    private function refreshAccessToken(object $api): bool
    {
        $url = $this->apiUrl($api, '/oauth/token');
        $payload = $this->tokenPayload($api);

        try {
            $response = Http::timeout((int) config('picks.api_timeout', 8))
                ->acceptJson()
                ->asForm()
                ->post($url, $payload);

            if (! $response->successful()) {
                return false;
            }

            $newTokens = $response->json();
            if (! is_array($newTokens) || empty($newTokens['access_token'])) {
                return false;
            }

            $update = [
                'access_token' => $newTokens['access_token'],
            ];
            if (! empty($newTokens['refresh_token'])) {
                $update['refresh_token'] = $newTokens['refresh_token'];
            }

            DB::connection($this->connection())
                ->table($this->picks->qualifiedTable('api_access'))
                ->where('client_name', 'SD')
                ->update($update);

            return true;
        } catch (\Throwable $e) {
            $this->safeLog('debug', 'Picks OAuth token refresh failed', ['url' => $url, 'error' => $e->getMessage()]);

            return false;
        }
    }

    /**
     * @param  object  $api
     * @return array<string, string>
     */
    private function tokenPayload(object $api): array
    {
        if (! empty($api->refresh_token)) {
            return [
                'client_id'     => (string) ($api->client_id ?? ''),
                'client_secret' => (string) ($api->client_secret ?? ''),
                'grant_type'    => 'refresh_token',
                'refresh_token' => (string) $api->refresh_token,
            ];
        }

        return [
            'client_id'     => (string) ($api->client_id ?? ''),
            'client_secret' => (string) ($api->client_secret ?? ''),
            'grant_type'    => 'password',
            'username'      => (string) ($api->username ?? ''),
            'password'      => (string) ($api->password ?? ''),
        ];
    }

    /**
     * @param  object  $api
     */
    private function apiUrl(object $api, string $path): string
    {
        $host = rtrim((string) $api->hostname, '/');
        $scheme = str_starts_with($host, 'http') ? '' : 'http://';

        return $scheme.$host.$path;
    }

    private function connection(): string
    {
        return (string) config('picks.connection', 'sports_db');
    }

    /**
     * Never let log channel failures (e.g. storage/logs not writable) break grading API responses.
     *
     * @param  array<string, mixed>  $context
     */
    private function safeLog(string $level, string $message, array $context = []): void
    {
        try {
            Log::log($level, $message, $context);
        } catch (\Throwable) {
            // ignore
        }
    }
}
