<?php

namespace App\Services\JobJar;

use App\Models\JobJar\JobJarPlan;
use App\Models\JobJar\JobJarProject;
use App\Models\JobJar\JobJarTicket;
use App\Repositories\JobJar\JobJarRepository;
use Illuminate\Support\Str;

class JobJarService
{
    public function __construct(
        protected JobJarRepository $repo,
        protected JobJarAnthropicService $ai,
        protected JobJarCursorService $cursor
    ) {
    }

    public function board(?string $tenantSlug = null): array
    {
        $this->ensureSeeded();

        if (config('job_jar.pilots_enabled') && ($tenantSlug === null || $tenantSlug === '')) {
            $tenantSlug = config('job_jar.default_tenant');
        } elseif (!config('job_jar.pilots_enabled')) {
            $tenantSlug = null;
        }

        $projects = $this->repo->projectsWithPlans($tenantSlug)->map(function (JobJarProject $p) {
            return $this->serializeProject($p);
        })->values()->all();

        return [
            'projects' => $projects,
            'ai_enabled' => $this->ai->isEnabled(),
            'cursor_enabled' => $this->cursor->isEnabled(),
            'cursor_status' => $this->cursor->statusMessage(),
            'mlb_daily_through' => config('job_jar.mlb_daily_through'),
            'money_tags' => config('job_jar.money_tags', []),
            'money_results' => config('job_jar.money_results', []),
            'pilots_enabled' => (bool) config('job_jar.pilots_enabled'),
            'tenant' => $tenantSlug,
            'money_ledger' => $this->repo->recentMoneyLedger(24)->map(function ($row) {
                return $this->serializeMoneyLedger($row);
            })->values()->all(),
        ];
    }

    public function createProject(array $data): array
    {
        $project = $this->repo->createProject([
            'title' => $data['title'],
            'summary' => $data['summary'] ?? null,
            'money_hypothesis' => $data['money_hypothesis'] ?? null,
            'status' => $data['status'] ?? 'active',
            'tenant_slug' => $data['tenant_slug'] ?? config('job_jar.default_tenant'),
        ]);

        return $this->serializeProject($project->load('plans'));
    }

    public function updateProject(string $id, array $data): ?array
    {
        $project = $this->repo->findProject($id);
        if (!$project) {
            return null;
        }

        $project = $this->repo->updateProject($project, array_filter([
            'title' => $data['title'] ?? null,
            'summary' => $data['summary'] ?? null,
            'money_hypothesis' => $data['money_hypothesis'] ?? null,
            'status' => $data['status'] ?? null,
            'tenant_slug' => $data['tenant_slug'] ?? null,
        ], function ($v) {
            return $v !== null;
        }));

        return $this->serializeProject($project);
    }

    public function createPlan(array $data): array
    {
        $plan = $this->repo->createPlan([
            'project_id' => $data['project_id'],
            'title' => $data['title'],
            'definition' => $data['definition'] ?? null,
            'goals' => $data['goals'] ?? null,
            'lane' => $data['lane'] ?? 'wish_list',
            'priority' => (int) ($data['priority'] ?? 3),
            'target_date' => $data['target_date'] ?? null,
            'owner' => $data['owner'] ?? 'magic',
            'napkin_text' => $data['napkin_text'] ?? null,
            'money_hypothesis' => $data['money_hypothesis'] ?? null,
            'money_tag' => $data['money_tag'] ?? null,
            'money_result' => $data['money_result'] ?? 'pending',
            'money_outcome' => $data['money_outcome'] ?? null,
            'status' => $data['status'] ?? 'open',
        ]);

        return $this->serializePlan($plan);
    }

    public function updatePlan(string $id, array $data): ?array
    {
        $plan = $this->repo->findPlan($id);
        if (!$plan) {
            return null;
        }

        $allowed = [
            'title', 'definition', 'goals', 'lane', 'priority', 'target_date',
            'owner', 'napkin_text', 'money_hypothesis', 'money_tag', 'money_result',
            'money_outcome', 'status', 'project_id',
        ];
        $patch = [];
        foreach ($allowed as $key) {
            if (array_key_exists($key, $data)) {
                $patch[$key] = $data[$key];
            }
        }
        if (isset($patch['priority'])) {
            $patch['priority'] = (int) $patch['priority'];
        }

        $plan = $this->repo->updatePlan($plan, $patch);

        return $this->serializePlan($plan);
    }

    public function deletePlan(string $id): bool
    {
        $plan = $this->repo->findPlan($id);
        if (!$plan) {
            return false;
        }
        $this->repo->deletePlan($plan);

        return true;
    }

    /**
     * Phase 2 — launch Cursor Cloud Agent on an Active plan.
     *
     * @return array{ok: bool, message: string, plan: ?array, run: ?array}
     */
    public function launchCursorAgent(string $planId): array
    {
        $plan = $this->repo->findPlan($planId);
        if (!$plan) {
            return ['ok' => false, 'message' => 'Plan not found.', 'plan' => null, 'run' => null];
        }

        if ($plan->lane !== 'active') {
            return [
                'ok' => false,
                'message' => 'Move the plan to Active before launching Cursor.',
                'plan' => $this->serializePlan($plan),
                'run' => null,
            ];
        }

        if (($plan->status ?? 'open') !== 'open') {
            return [
                'ok' => false,
                'message' => 'Only open Active plans can launch an agent.',
                'plan' => $this->serializePlan($plan),
                'run' => null,
            ];
        }

        $prompt = $this->buildCursorPrompt($plan);
        $result = $this->cursor->launchAgent($prompt, 'JobJar · '.$plan->title);

        if (!$result['ok']) {
            return [
                'ok' => false,
                'message' => $result['message'],
                'plan' => $this->serializePlan($plan),
                'run' => null,
            ];
        }

        $run = $this->repo->createAgentRun([
            'plan_id' => $plan->id,
            'cursor_agent_id' => $result['agent_id'],
            'cursor_run_id' => $result['run_id'],
            'agent_url' => $result['agent_url'],
            'status' => $result['raw']['run']['status'] ?? 'CREATING',
            'prompt' => $prompt,
            'meta' => [
                'raw' => $result['raw'],
                'launched_at' => now()->toIso8601String(),
            ],
        ]);

        $plan->load('latestAgentRun');

        return [
            'ok' => true,
            'message' => 'Cursor agent launched — Magic can review the PR when ready.',
            'plan' => $this->serializePlan($plan),
            'run' => $this->serializeAgentRun($run),
        ];
    }

    /**
     * Refresh local agent-run status from Cursor API.
     *
     * @return array{ok: bool, message: string, run: ?array}
     */
    public function refreshCursorAgent(string $planId): array
    {
        $run = $this->repo->latestAgentRunForPlan($planId);
        if (!$run || !$run->cursor_agent_id) {
            return ['ok' => false, 'message' => 'No Cursor agent for this plan yet.', 'run' => null];
        }

        $agent = $this->cursor->getAgent($run->cursor_agent_id);
        $runStatus = null;
        if ($run->cursor_run_id) {
            $runInfo = $this->cursor->getRun($run->cursor_agent_id, $run->cursor_run_id);
            if ($runInfo['ok']) {
                $runStatus = $runInfo['status'];
            }
        }

        if (!$agent['ok'] && $runStatus === null) {
            return ['ok' => false, 'message' => $agent['message'], 'run' => $this->serializeAgentRun($run)];
        }

        $status = $runStatus ?: ($agent['status'] ?? $run->status);
        $meta = $run->meta ?? [];
        $meta['last_refresh'] = now()->toIso8601String();
        if ($agent['ok']) {
            $meta['agent'] = $agent['raw'];
        }

        $run = $this->repo->updateAgentRun($run, [
            'status' => $status ?: $run->status,
            'agent_url' => $agent['agent_url'] ?: $run->agent_url,
            'meta' => $meta,
        ]);

        return [
            'ok' => true,
            'message' => 'Agent status updated.',
            'run' => $this->serializeAgentRun($run),
        ];
    }

    /**
     * Tag $Money outcome on a plan and append ledger row.
     */
    public function tagMoney(string $planId, array $data): ?array
    {
        $plan = $this->repo->findPlan($planId);
        if (!$plan) {
            return null;
        }

        $tags = config('job_jar.money_tags', []);
        $results = config('job_jar.money_results', []);
        $tag = $data['money_tag'] ?? $plan->money_tag;
        $result = $data['money_result'] ?? $plan->money_result ?? 'pending';
        $outcome = $data['money_outcome'] ?? $plan->money_outcome;

        if ($tag !== null && $tag !== '' && !in_array($tag, $tags, true)) {
            throw new \InvalidArgumentException('Invalid money_tag.');
        }
        if ($result !== null && $result !== '' && !in_array($result, $results, true)) {
            throw new \InvalidArgumentException('Invalid money_result.');
        }

        $plan = $this->repo->updatePlan($plan, [
            'money_tag' => $tag,
            'money_result' => $result,
            'money_outcome' => $outcome,
            'money_hypothesis' => array_key_exists('money_hypothesis', $data)
                ? $data['money_hypothesis']
                : $plan->money_hypothesis,
        ]);

        $ledger = $this->repo->createMoneyLedger([
            'plan_id' => $plan->id,
            'project_id' => $plan->project_id,
            'tag' => $tag ?: 'ops',
            'result' => $result ?: 'pending',
            'note' => $outcome,
            'amount' => $data['amount'] ?? null,
        ]);

        return [
            'plan' => $this->serializePlan($plan),
            'ledger' => $this->serializeMoneyLedger($ledger),
        ];
    }

    protected function buildCursorPrompt(JobJarPlan $plan): string
    {
        $parts = [
            'You are Magic shipping an Active Starshiip Job Jar ticket for SportsData Odds (Laravel).',
            'Coach = Marc. Prefer Marc betting terms: ATS · OU · SU only (never invent synonyms).',
            'Claude love tone in PR descriptions — strength, no shame.',
            'Follow repo conventions: API /api/v1/, Service+Repository, Axios SPA, Swal toast, Tailwind.',
            'Do not commit .cursor/ or secrets. Open a PR when done if configured.',
            '',
            '## Ticket',
            'Title: '.$plan->title,
            'Definition: '.($plan->definition ?: '(none)'),
            'Goals: '.($plan->goals ?: '(none)'),
            'Priority: P'.(int) $plan->priority,
            'Target date: '.(optional($plan->target_date)->format('Y-m-d') ?: '(none)'),
            '$Money hypothesis: '.($plan->money_hypothesis ?: '(none)'),
            '$Money tag: '.($plan->money_tag ?: '(none)'),
            'Napkin: '.($plan->napkin_text ?: '(none)'),
            '',
            '## Required',
            '1) Implement the definition against this codebase.',
            '2) Keep mobile-ready (320px+) and Apple Safari-safe.',
            '3) Summarize what shipped for Coach in the PR body with a Magic — play to Coach brief.',
        ];

        return implode("\n", $parts);
    }

    public function defineTicket(array $data): array
    {
        $napkin = trim($data['napkin_text'] ?? '');
        $projectId = $data['project_id'] ?? null;

        $ticket = $this->repo->createTicket([
            'project_id' => $projectId,
            'napkin_text' => $napkin,
            'status' => 'draft',
        ]);

        $snapshot = $this->repo->plansSnapshot();
        $system = $this->systemPrompt($snapshot);

        $userPrompt = "Coach submitted a napkin ticket. Define it for the Job Jar.\n\n"
            . "Napkin:\n{$napkin}\n\n"
            . "Reply with:\n"
            . "1) Encouraging one-liner (Claude love — never yell)\n"
            . "2) Proposed title\n"
            . "3) Definition (use Marc terms ATS / OU / SU when relevant)\n"
            . "4) Goals\n"
            . "5) Suggested lane (daily|active|wish_list) and priority 1-5\n"
            . "6) Suggested target date if obvious\n"
            . "7) \$Money / visitor hypothesis\n"
            . "8) Magic — play to Coach (1-3 steps)\n"
            . "Also end with a JSON block in a fenced code fence labeled json with keys: "
            . "title, definition, goals, lane, priority, target_date, money_hypothesis, magic_brief (array of strings).";

        $reply = $this->ai->complete($system, [
            ['role' => 'user', 'content' => $userPrompt],
        ]);

        $parsed = $this->extractJsonBlock($reply);
        $definition = array_merge([
            'raw_reply' => $reply,
            'title' => $parsed['title'] ?? Str::limit($napkin, 80),
            'definition' => $parsed['definition'] ?? null,
            'goals' => $parsed['goals'] ?? null,
            'lane' => $parsed['lane'] ?? 'wish_list',
            'priority' => (int) ($parsed['priority'] ?? 3),
            'target_date' => $parsed['target_date'] ?? null,
            'money_hypothesis' => $parsed['money_hypothesis'] ?? null,
            'magic_brief' => $parsed['magic_brief'] ?? [],
        ], $parsed ?: []);

        $ticket = $this->repo->updateTicket($ticket, [
            'claude_definition' => $definition,
            'status' => 'defined',
        ]);

        return [
            'ticket' => $this->serializeTicket($ticket),
            'reply' => $reply,
        ];
    }

    public function acceptTicket(string $ticketId, array $overrides = []): ?array
    {
        $ticket = $this->repo->findTicket($ticketId);
        if (!$ticket) {
            return null;
        }

        $def = $ticket->claude_definition ?? [];
        $projectId = $overrides['project_id'] ?? $ticket->project_id;
        if (!$projectId) {
            $first = $this->repo->projectsWithPlans()->first();
            $projectId = $first ? $first->id : null;
        }
        if (!$projectId) {
            $project = $this->repo->createProject([
                'title' => 'Starshiip · MJR',
                'summary' => 'Default Job Jar project',
                'status' => 'active',
            ]);
            $projectId = $project->id;
        }

        $plan = $this->repo->createPlan([
            'project_id' => $projectId,
            'title' => $overrides['title'] ?? ($def['title'] ?? 'Untitled ticket'),
            'definition' => $overrides['definition'] ?? ($def['definition'] ?? null),
            'goals' => $overrides['goals'] ?? ($def['goals'] ?? null),
            'lane' => $overrides['lane'] ?? ($def['lane'] ?? 'active'),
            'priority' => (int) ($overrides['priority'] ?? ($def['priority'] ?? 3)),
            'target_date' => $overrides['target_date'] ?? ($def['target_date'] ?? null),
            'owner' => $overrides['owner'] ?? 'magic',
            'napkin_text' => $ticket->napkin_text,
            'money_hypothesis' => $overrides['money_hypothesis'] ?? ($def['money_hypothesis'] ?? null),
            'status' => 'open',
        ]);

        $this->repo->updateTicket($ticket, [
            'project_id' => $projectId,
            'plan_id' => $plan->id,
            'status' => 'accepted',
        ]);

        return $this->serializePlan($plan);
    }

    public function getOrCreateThread(?string $projectId): array
    {
        $this->ensureSeeded();
        $thread = $this->repo->findOrCreateThread($projectId, 'Coach room');
        $thread = $this->repo->threadWithMessages($thread->id);

        return $this->serializeThread($thread);
    }

    public function sendChat(?string $projectId, ?string $threadId, string $body): array
    {
        $this->ensureSeeded();

        if ($threadId) {
            $thread = $this->repo->threadWithMessages($threadId);
        } else {
            $thread = $this->repo->findOrCreateThread($projectId, 'Coach room');
            $thread = $this->repo->threadWithMessages($thread->id);
        }

        if (!$thread) {
            throw new \RuntimeException('Chat thread not found.');
        }

        $this->repo->addMessage($thread->id, 'user', $body);

        $snapshot = $this->repo->plansSnapshot();
        $system = $this->systemPrompt($snapshot);

        $history = $this->repo->recentMessages($thread->id, 20);
        $messages = [];
        foreach ($history as $msg) {
            if ($msg->role === 'system') {
                continue;
            }
            $messages[] = [
                'role' => $msg->role === 'assistant' ? 'assistant' : 'user',
                'content' => $msg->body,
            ];
        }

        $reply = $this->ai->complete($system, $messages);
        $assistant = $this->repo->addMessage($thread->id, 'assistant', $reply);

        return [
            'thread_id' => $thread->id,
            'user_message' => ['id' => null, 'role' => 'user', 'body' => $body],
            'assistant_message' => $this->serializeMessage($assistant),
            'ai_enabled' => $this->ai->isEnabled(),
        ];
    }

    public function ensureSeeded(): void
    {
        if ($this->repo->projectCount() > 0) {
            return;
        }

        $project = $this->repo->createProject([
            'title' => 'Starshiip · MJR 2026',
            'summary' => 'Job Jar home — Coach feeds 2 Mins weekly; Magic ships; Claude defines with love.',
            'money_hypothesis' => 'Smoother boards → more visitors → bigger Bus → fleet → $Money.',
            'status' => 'active',
            'tenant_slug' => config('job_jar.default_tenant', 'sportsdata'),
        ]);

        $mlbThrough = config('job_jar.mlb_daily_through', '2026-09-30');

        $this->repo->createPlan([
            'project_id' => $project->id,
            'title' => 'Feed / manage 2 Mins weekly',
            'definition' => 'Coach feeds the 2 Mins weekly package as the operating rhythm example for Job Jar.',
            'goals' => 'Keep weekly 2 Mins cadence visible as a Daily MJR item; measure input vs visitor/$Money output.',
            'lane' => 'daily',
            'priority' => 1,
            'target_date' => null,
            'owner' => 'coach',
            'napkin_text' => 'Im gonna feed the 2 mins weekly',
            'money_hypothesis' => 'Weekly feed consistency → Them trust → bigger Bus.',
            'status' => 'open',
        ]);

        $this->repo->createPlan([
            'project_id' => $project->id,
            'title' => '2 Mins MLB ops (through ' . $mlbThrough . ')',
            'definition' => 'Marc manages 2 Mins MLB until ' . $mlbThrough . ' — track as Daily MJR.',
            'goals' => 'Daily checklist green through ' . $mlbThrough . '; then review / Wish List next season ops.',
            'lane' => 'daily',
            'priority' => 1,
            'target_date' => $mlbThrough,
            'owner' => 'coach',
            'napkin_text' => 'I manage the 2 mins MLB until 9/30',
            'money_hypothesis' => 'Reliable MLB 2 Mins through 9/30 keeps Them on the Bus.',
            'status' => 'open',
        ]);

        $this->repo->createPlan([
            'project_id' => $project->id,
            'title' => 'Define ATS & OU on the 2 Mins entry / Matrix page',
            'definition' => 'Type picker on `/2mins-matrix` is Marc’s ATS | OU | SU (OUATS stored, shown as OU). '
                . 'Entry/chrome must make ATS & OU obvious for Them in ~3s. Spec: docs/4D_Page_View_Spec.md § Type picker.',
            'goals' => 'Clear Type labels on entry; no raw OUATS in UI; mobile 320px+ readable; Magic brief ready for Coach.',
            'lane' => 'active',
            'priority' => 2,
            'target_date' => null,
            'owner' => 'magic',
            'napkin_text' => 'I want him to define Ats & ou on the entry page etc',
            'money_hypothesis' => 'Clear ATS/OU entry → less trip-ups → more visitors → $Money.',
            'money_tag' => 'visitor',
            'money_result' => 'pending',
            'status' => 'open',
        ]);

        $this->repo->findOrCreateThread($project->id, 'Coach room');
    }

    protected function systemPrompt(array $snapshot): string
    {
        $board = json_encode($snapshot, JSON_PRETTY_PRINT);

        return <<<SYS
You are Claude inside SportsData Odds Starshiip Job Jar admin.
Roles: Coach = Marc (vision, tickets). Magic = builder (ships Active). You = Claude.
Tone: Claude love — strength, clarity, encouragement. NEVER yell, shame, or scold. Better than yelling.
Us & Them: help Us serve Them (visitors, members, future SportsData pilots).
Marc betting language: ATS, OU, SU only (never invent synonyms). DB may use OUATS; UI says OU.
Lanes: daily (MJR ops), active, wish_list. Priority 1-5. Always push definition · goals · dates · input vs \$Money.
End useful replies with **Magic — play to Coach:** 1-3 concrete next actions.
Marc manages 2 Mins MLB daily items through 2026-09-30; weekly 2 Mins feed is the operating example.
Horizon: smoother UX → visitors → bigger Bus → fleet → Magic → SaaS pilots.

Current open Job Jar snapshot:
{$board}
SYS;
    }

    protected function extractJsonBlock(string $reply): array
    {
        if (preg_match('/```json\s*(\{.*?\})\s*```/s', $reply, $m)) {
            $decoded = json_decode($m[1], true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }
        if (preg_match('/(\{[^{}]*"title"\s*:.*\})/s', $reply, $m2)) {
            $decoded = json_decode($m2[1], true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return [];
    }

    protected function serializeProject(JobJarProject $p): array
    {
        return [
            'id' => $p->id,
            'title' => $p->title,
            'summary' => $p->summary,
            'money_hypothesis' => $p->money_hypothesis,
            'status' => $p->status,
            'tenant_slug' => $p->tenant_slug,
            'plans' => $p->plans->map(function (JobJarPlan $plan) {
                return $this->serializePlan($plan);
            })->values()->all(),
            'updated_at' => optional($p->updated_at)->toIso8601String(),
        ];
    }

    protected function serializePlan(JobJarPlan $plan): array
    {
        $run = $plan->relationLoaded('latestAgentRun')
            ? $plan->latestAgentRun
            : $plan->latestAgentRun()->first();

        return [
            'id' => $plan->id,
            'project_id' => $plan->project_id,
            'title' => $plan->title,
            'definition' => $plan->definition,
            'goals' => $plan->goals,
            'lane' => $plan->lane,
            'priority' => (int) $plan->priority,
            'target_date' => optional($plan->target_date)->format('Y-m-d'),
            'owner' => $plan->owner,
            'napkin_text' => $plan->napkin_text,
            'money_hypothesis' => $plan->money_hypothesis,
            'money_tag' => $plan->money_tag,
            'money_result' => $plan->money_result,
            'money_outcome' => $plan->money_outcome,
            'status' => $plan->status,
            'agent_run' => $run ? $this->serializeAgentRun($run) : null,
            'updated_at' => optional($plan->updated_at)->toIso8601String(),
        ];
    }

    protected function serializeAgentRun($run): array
    {
        return [
            'id' => $run->id,
            'plan_id' => $run->plan_id,
            'cursor_agent_id' => $run->cursor_agent_id,
            'cursor_run_id' => $run->cursor_run_id,
            'agent_url' => $run->agent_url,
            'status' => $run->status,
            'created_at' => optional($run->created_at)->toIso8601String(),
            'updated_at' => optional($run->updated_at)->toIso8601String(),
        ];
    }

    protected function serializeMoneyLedger($row): array
    {
        return [
            'id' => $row->id,
            'plan_id' => $row->plan_id,
            'project_id' => $row->project_id,
            'tag' => $row->tag,
            'result' => $row->result,
            'note' => $row->note,
            'amount' => $row->amount,
            'created_at' => optional($row->created_at)->toIso8601String(),
        ];
    }

    protected function serializeTicket(JobJarTicket $ticket): array
    {
        return [
            'id' => $ticket->id,
            'project_id' => $ticket->project_id,
            'plan_id' => $ticket->plan_id,
            'napkin_text' => $ticket->napkin_text,
            'claude_definition' => $ticket->claude_definition,
            'status' => $ticket->status,
        ];
    }

    protected function serializeThread($thread): array
    {
        return [
            'id' => $thread->id,
            'project_id' => $thread->project_id,
            'title' => $thread->title,
            'messages' => $thread->messages->map(function ($m) {
                return $this->serializeMessage($m);
            })->values()->all(),
        ];
    }

    protected function serializeMessage($m): array
    {
        return [
            'id' => $m->id,
            'role' => $m->role,
            'body' => $m->body,
            'meta' => $m->meta,
            'created_at' => optional($m->created_at)->toIso8601String(),
        ];
    }
}
