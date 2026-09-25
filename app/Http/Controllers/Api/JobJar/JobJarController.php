<?php

namespace App\Http\Controllers\Api\JobJar;

use App\Http\Controllers\Controller;
use App\Services\JobJar\JobJarService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JobJarController extends Controller
{
    public function __construct(
        protected JobJarService $service
    ) {
        $this->middleware('auth');
    }

    public function board(Request $request): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => 'Job Jar board loaded.',
            'data' => $this->service->board($request->query('tenant')),
        ]);
    }

    public function storeProject(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'summary' => 'nullable|string|max:10000',
            'money_hypothesis' => 'nullable|string|max:5000',
            'status' => 'nullable|in:active,archived',
            'tenant_slug' => 'nullable|string|max:64',
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Project saved.',
            'data' => $this->service->createProject($data),
        ], 201);
    }

    public function updateProject(Request $request, string $id): JsonResponse
    {
        $data = $request->validate([
            'title' => 'sometimes|required|string|max:200',
            'summary' => 'nullable|string|max:10000',
            'money_hypothesis' => 'nullable|string|max:5000',
            'status' => 'nullable|in:active,archived',
            'tenant_slug' => 'nullable|string|max:64',
        ]);

        $project = $this->service->updateProject($id, $data);
        if (!$project) {
            return response()->json([
                'status' => false,
                'message' => 'Project not found.',
                'errors' => [],
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Project updated.',
            'data' => $project,
        ]);
    }

    public function storePlan(Request $request): JsonResponse
    {
        $data = $request->validate([
            'project_id' => 'required|uuid',
            'title' => 'required|string|max:255',
            'definition' => 'nullable|string|max:10000',
            'goals' => 'nullable|string|max:10000',
            'lane' => 'required|in:daily,active,wish_list',
            'priority' => 'required|integer|min:1|max:5',
            'target_date' => 'nullable|date',
            'owner' => 'nullable|in:coach,magic',
            'napkin_text' => 'nullable|string|max:10000',
            'money_hypothesis' => 'nullable|string|max:5000',
            'money_tag' => 'nullable|in:friction,visitor,revenue,retention,ops',
            'money_result' => 'nullable|in:pending,win,lose,unknown',
            'money_outcome' => 'nullable|string|max:5000',
            'status' => 'nullable|in:open,done,archived',
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Plan saved.',
            'data' => $this->service->createPlan($data),
        ], 201);
    }

    public function updatePlan(Request $request, string $id): JsonResponse
    {
        $data = $request->validate([
            'project_id' => 'sometimes|uuid',
            'title' => 'sometimes|required|string|max:255',
            'definition' => 'nullable|string|max:10000',
            'goals' => 'nullable|string|max:10000',
            'lane' => 'sometimes|in:daily,active,wish_list',
            'priority' => 'sometimes|integer|min:1|max:5',
            'target_date' => 'nullable|date',
            'owner' => 'nullable|in:coach,magic',
            'napkin_text' => 'nullable|string|max:10000',
            'money_hypothesis' => 'nullable|string|max:5000',
            'money_tag' => 'nullable|in:friction,visitor,revenue,retention,ops',
            'money_result' => 'nullable|in:pending,win,lose,unknown',
            'money_outcome' => 'nullable|string|max:5000',
            'status' => 'nullable|in:open,done,archived',
        ]);

        $plan = $this->service->updatePlan($id, $data);
        if (!$plan) {
            return response()->json([
                'status' => false,
                'message' => 'Plan not found.',
                'errors' => [],
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Plan updated.',
            'data' => $plan,
        ]);
    }

    public function destroyPlan(string $id): JsonResponse
    {
        if (!$this->service->deletePlan($id)) {
            return response()->json([
                'status' => false,
                'message' => 'Plan not found.',
                'errors' => [],
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Plan removed.',
            'data' => [],
        ]);
    }

    public function defineTicket(Request $request): JsonResponse
    {
        $data = $request->validate([
            'napkin_text' => 'required|string|max:10000',
            'project_id' => 'nullable|uuid',
        ]);

        $result = $this->service->defineTicket($data);

        return response()->json([
            'status' => true,
            'message' => 'Ticket defined with Claude love.',
            'data' => $result,
        ]);
    }

    public function acceptTicket(Request $request, string $id): JsonResponse
    {
        $data = $request->validate([
            'project_id' => 'nullable|uuid',
            'title' => 'nullable|string|max:255',
            'definition' => 'nullable|string|max:10000',
            'goals' => 'nullable|string|max:10000',
            'lane' => 'nullable|in:daily,active,wish_list',
            'priority' => 'nullable|integer|min:1|max:5',
            'target_date' => 'nullable|date',
            'owner' => 'nullable|in:coach,magic',
            'money_hypothesis' => 'nullable|string|max:5000',
        ]);

        $plan = $this->service->acceptTicket($id, $data);
        if (!$plan) {
            return response()->json([
                'status' => false,
                'message' => 'Ticket not found.',
                'errors' => [],
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Ticket saved to the Job Jar.',
            'data' => $plan,
        ]);
    }

    public function thread(Request $request): JsonResponse
    {
        $data = $request->validate([
            'project_id' => 'nullable|uuid',
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Coach room loaded.',
            'data' => $this->service->getOrCreateThread($data['project_id'] ?? null),
        ]);
    }

    public function sendMessage(Request $request): JsonResponse
    {
        $data = $request->validate([
            'project_id' => 'nullable|uuid',
            'thread_id' => 'nullable|uuid',
            'body' => 'required|string|max:10000',
        ]);

        $result = $this->service->sendChat(
            $data['project_id'] ?? null,
            $data['thread_id'] ?? null,
            $data['body']
        );

        return response()->json([
            'status' => true,
            'message' => 'Message sent.',
            'data' => $result,
        ]);
    }

    public function launchAgent(string $id): JsonResponse
    {
        $result = $this->service->launchCursorAgent($id);

        return response()->json([
            'status' => (bool) $result['ok'],
            'message' => $result['message'],
            'data' => [
                'plan' => $result['plan'],
                'run' => $result['run'],
            ],
            'errors' => $result['ok'] ? [] : ['agent' => [$result['message']]],
        ], $result['ok'] ? 200 : 422);
    }

    public function refreshAgent(string $id): JsonResponse
    {
        $result = $this->service->refreshCursorAgent($id);

        return response()->json([
            'status' => (bool) $result['ok'],
            'message' => $result['message'],
            'data' => ['run' => $result['run']],
            'errors' => $result['ok'] ? [] : ['agent' => [$result['message']]],
        ], $result['ok'] ? 200 : 422);
    }

    public function tagMoney(Request $request, string $id): JsonResponse
    {
        $data = $request->validate([
            'money_tag' => 'nullable|in:friction,visitor,revenue,retention,ops',
            'money_result' => 'nullable|in:pending,win,lose,unknown',
            'money_outcome' => 'nullable|string|max:5000',
            'money_hypothesis' => 'nullable|string|max:5000',
            'amount' => 'nullable|numeric',
        ]);

        try {
            $result = $this->service->tagMoney($id, $data);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => ['money' => [$e->getMessage()]],
            ], 422);
        }

        if (!$result) {
            return response()->json([
                'status' => false,
                'message' => 'Plan not found.',
                'errors' => [],
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => '$Money tag saved.',
            'data' => $result,
        ]);
    }
}
