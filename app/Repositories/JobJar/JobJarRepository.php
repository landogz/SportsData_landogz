<?php

namespace App\Repositories\JobJar;

use App\Models\JobJar\JobJarAgentRun;
use App\Models\JobJar\JobJarChatMessage;
use App\Models\JobJar\JobJarChatThread;
use App\Models\JobJar\JobJarMoneyLedger;
use App\Models\JobJar\JobJarPlan;
use App\Models\JobJar\JobJarProject;
use App\Models\JobJar\JobJarTicket;

class JobJarRepository
{
    public function projectsWithPlans(?string $tenantSlug = null)
    {
        $q = JobJarProject::query()
            ->with([
                'plans' => function ($q) {
                    $q->with('latestAgentRun')
                        ->orderByRaw("FIELD(lane, 'daily', 'active', 'wish_list')")
                        ->orderBy('priority')
                        ->orderBy('created_at');
                },
            ])
            ->where('status', '!=', 'archived');

        if ($tenantSlug !== null && $tenantSlug !== '') {
            $q->where('tenant_slug', $tenantSlug);
        }

        return $q->orderBy('created_at')->get();
    }

    public function findProject(string $id): ?JobJarProject
    {
        return JobJarProject::with('plans')->find($id);
    }

    public function createProject(array $data): JobJarProject
    {
        return JobJarProject::create($data);
    }

    public function updateProject(JobJarProject $project, array $data): JobJarProject
    {
        $project->update($data);

        return $project->fresh('plans');
    }

    public function findPlan(string $id): ?JobJarPlan
    {
        return JobJarPlan::find($id);
    }

    public function createPlan(array $data): JobJarPlan
    {
        return JobJarPlan::create($data);
    }

    public function updatePlan(JobJarPlan $plan, array $data): JobJarPlan
    {
        $plan->update($data);

        return $plan->fresh();
    }

    public function deletePlan(JobJarPlan $plan): void
    {
        $plan->delete();
    }

    public function createTicket(array $data): JobJarTicket
    {
        return JobJarTicket::create($data);
    }

    public function findTicket(string $id): ?JobJarTicket
    {
        return JobJarTicket::find($id);
    }

    public function updateTicket(JobJarTicket $ticket, array $data): JobJarTicket
    {
        $ticket->update($data);

        return $ticket->fresh();
    }

    public function plansSnapshot(): array
    {
        return JobJarPlan::query()
            ->where('status', 'open')
            ->orderByRaw("FIELD(lane, 'daily', 'active', 'wish_list')")
            ->orderBy('priority')
            ->get(['id', 'title', 'lane', 'priority', 'goals', 'target_date', 'owner'])
            ->toArray();
    }

    public function findOrCreateThread(?string $projectId, string $title = 'Coach room'): JobJarChatThread
    {
        $query = JobJarChatThread::query();
        if ($projectId) {
            $thread = $query->where('project_id', $projectId)->orderBy('created_at')->first();
            if ($thread) {
                return $thread;
            }

            return JobJarChatThread::create([
                'project_id' => $projectId,
                'title' => $title,
            ]);
        }

        $thread = JobJarChatThread::whereNull('project_id')->orderBy('created_at')->first();
        if ($thread) {
            return $thread;
        }

        return JobJarChatThread::create([
            'project_id' => null,
            'title' => $title,
        ]);
    }

    public function threadWithMessages(string $threadId): ?JobJarChatThread
    {
        return JobJarChatThread::with('messages')->find($threadId);
    }

    public function addMessage(string $threadId, string $role, string $body, ?array $meta = null): JobJarChatMessage
    {
        return JobJarChatMessage::create([
            'thread_id' => $threadId,
            'role' => $role,
            'body' => $body,
            'meta' => $meta,
        ]);
    }

    public function recentMessages(string $threadId, int $limit = 24)
    {
        return JobJarChatMessage::where('thread_id', $threadId)
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get()
            ->sortBy('created_at')
            ->values();
    }

    public function projectCount(): int
    {
        return JobJarProject::count();
    }

    public function createAgentRun(array $data): JobJarAgentRun
    {
        return JobJarAgentRun::create($data);
    }

    public function findAgentRun(string $id): ?JobJarAgentRun
    {
        return JobJarAgentRun::find($id);
    }

    public function latestAgentRunForPlan(string $planId): ?JobJarAgentRun
    {
        return JobJarAgentRun::where('plan_id', $planId)->orderByDesc('created_at')->first();
    }

    public function updateAgentRun(JobJarAgentRun $run, array $data): JobJarAgentRun
    {
        $run->update($data);

        return $run->fresh();
    }

    public function createMoneyLedger(array $data): JobJarMoneyLedger
    {
        return JobJarMoneyLedger::create($data);
    }

    public function recentMoneyLedger(int $limit = 40)
    {
        return JobJarMoneyLedger::query()
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }
}
