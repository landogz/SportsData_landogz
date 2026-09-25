<?php

namespace App\Services\JobJar;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class JobJarCursorService
{
    public function isEnabled(): bool
    {
        if (!config('job_jar.cursor_enabled')) {
            return false;
        }

        return (bool) config('job_jar.cursor_api_key')
            && (bool) config('job_jar.cursor_repo_url');
    }

    public function statusMessage(): string
    {
        if (!config('job_jar.cursor_enabled')) {
            return 'Cursor agents disabled (JOB_JAR_CURSOR_ENABLED=false).';
        }
        if (!config('job_jar.cursor_api_key')) {
            return 'Set CURSOR_API_KEY to launch Cloud Agents.';
        }
        if (!config('job_jar.cursor_repo_url')) {
            return 'Set JOB_JAR_CURSOR_REPO_URL to a GitHub repo Cursor can clone.';
        }

        return 'Cursor Cloud Agents ready.';
    }

    /**
     * Launch a Cloud Agent for an Active Job Jar plan.
     *
     * @return array{ok: bool, message: string, agent_id: ?string, run_id: ?string, agent_url: ?string, raw: array}
     */
    public function launchAgent(string $prompt, string $name): array
    {
        if (!$this->isEnabled()) {
            return [
                'ok' => false,
                'message' => $this->statusMessage(),
                'agent_id' => null,
                'run_id' => null,
                'agent_url' => null,
                'raw' => [],
            ];
        }

        $payload = [
            'prompt' => ['text' => $prompt],
            'name' => mb_substr($name, 0, 100),
            'repos' => [[
                'url' => config('job_jar.cursor_repo_url'),
                'startingRef' => config('job_jar.cursor_starting_ref', 'main'),
            ]],
            'autoCreatePR' => (bool) config('job_jar.cursor_auto_create_pr', true),
            'skipReviewerRequest' => (bool) config('job_jar.cursor_skip_reviewer_request', true),
        ];

        $model = config('job_jar.cursor_model');
        if ($model) {
            $payload['model'] = ['id' => $model];
        }

        try {
            $response = Http::withBasicAuth((string) config('job_jar.cursor_api_key'), '')
                ->acceptJson()
                ->timeout(60)
                ->post(rtrim((string) config('job_jar.cursor_api_url'), '/').'/agents', $payload);

            if (!$response->successful()) {
                Log::warning('JobJar Cursor launch failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return [
                    'ok' => false,
                    'message' => $this->friendlyError($response->status(), $response->json() ?? [], $response->body()),
                    'agent_id' => null,
                    'run_id' => null,
                    'agent_url' => null,
                    'raw' => $response->json() ?? [],
                ];
            }

            $data = $response->json() ?? [];
            $agent = $data['agent'] ?? [];
            $run = $data['run'] ?? [];

            return [
                'ok' => true,
                'message' => 'Cursor agent launched.',
                'agent_id' => $agent['id'] ?? null,
                'run_id' => $run['id'] ?? ($agent['latestRunId'] ?? null),
                'agent_url' => $agent['url'] ?? null,
                'raw' => $data,
            ];
        } catch (\Throwable $e) {
            Log::warning('JobJar Cursor exception', ['message' => $e->getMessage()]);

            return [
                'ok' => false,
                'message' => 'Could not reach Cursor API: '.$e->getMessage(),
                'agent_id' => null,
                'run_id' => null,
                'agent_url' => null,
                'raw' => [],
            ];
        }
    }

    /**
     * @return array{ok: bool, message: string, status: ?string, agent_url: ?string, raw: array}
     */
    public function getAgent(string $agentId): array
    {
        if (!config('job_jar.cursor_api_key')) {
            return [
                'ok' => false,
                'message' => 'CURSOR_API_KEY missing.',
                'status' => null,
                'agent_url' => null,
                'raw' => [],
            ];
        }

        try {
            $response = Http::withBasicAuth((string) config('job_jar.cursor_api_key'), '')
                ->acceptJson()
                ->timeout(30)
                ->get(rtrim((string) config('job_jar.cursor_api_url'), '/').'/agents/'.rawurlencode($agentId));

            if (!$response->successful()) {
                return [
                    'ok' => false,
                    'message' => $this->friendlyError($response->status(), $response->json() ?? [], $response->body()),
                    'status' => null,
                    'agent_url' => null,
                    'raw' => $response->json() ?? [],
                ];
            }

            $data = $response->json() ?? [];

            return [
                'ok' => true,
                'message' => 'Agent loaded.',
                'status' => $data['status'] ?? null,
                'agent_url' => $data['url'] ?? null,
                'raw' => $data,
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'message' => $e->getMessage(),
                'status' => null,
                'agent_url' => null,
                'raw' => [],
            ];
        }
    }

    /**
     * @return array{ok: bool, message: string, status: ?string, raw: array}
     */
    public function getRun(string $agentId, string $runId): array
    {
        if (!config('job_jar.cursor_api_key')) {
            return [
                'ok' => false,
                'message' => 'CURSOR_API_KEY missing.',
                'status' => null,
                'raw' => [],
            ];
        }

        try {
            $response = Http::withBasicAuth((string) config('job_jar.cursor_api_key'), '')
                ->acceptJson()
                ->timeout(30)
                ->get(
                    rtrim((string) config('job_jar.cursor_api_url'), '/')
                    .'/agents/'.rawurlencode($agentId)
                    .'/runs/'.rawurlencode($runId)
                );

            if (!$response->successful()) {
                return [
                    'ok' => false,
                    'message' => $this->friendlyError($response->status(), $response->json() ?? [], $response->body()),
                    'status' => null,
                    'raw' => $response->json() ?? [],
                ];
            }

            $data = $response->json() ?? [];

            return [
                'ok' => true,
                'message' => 'Run loaded.',
                'status' => $data['status'] ?? null,
                'raw' => $data,
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'message' => $e->getMessage(),
                'status' => null,
                'raw' => [],
            ];
        }
    }

    protected function friendlyError(int $status, array $json, string $body): string
    {
        $msg = $json['message'] ?? $json['error'] ?? null;
        if (is_string($msg) && $msg !== '') {
            return "Cursor API {$status}: {$msg}";
        }

        $snip = mb_substr(trim($body), 0, 180);

        return "Cursor API {$status}".($snip !== '' ? ": {$snip}" : '');
    }
}
