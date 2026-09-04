<?php

namespace App\Http\Controllers\Api\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\Users\StoreUserRequest;
use App\Http\Requests\Users\UpdateUserRequest;
use App\Http\Requests\Users\UpdateUserSubscriptionRequest;
use App\Services\Users\UsersService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Throwable;

class UsersController extends Controller
{
    public function __construct(
        protected UsersService $service
    ) {
    }

    public function meta(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => 'Users meta loaded.',
            'data' => $this->service->pageMeta(),
        ]);
    }

    public function datatable(Request $request): JsonResponse
    {
        $params = $request->all();
        $focus = strtolower(trim((string) $request->input('focus', '')));
        $params['focus'] = in_array($focus, ['active', 'expired', 'none', 'logged24h'], true)
            ? $focus
            : '';

        return response()->json($this->service->datatable($params));
    }

    public function show(int $id): JsonResponse
    {
        try {
            return response()->json([
                'status' => true,
                'message' => 'User loaded.',
                'data' => $this->service->show($id),
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 404);
        }
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        try {
            $data = $this->service->create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => $request->input('password'),
                'privilege' => $request->input('privilege'),
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'status' => true,
                'message' => 'User created.',
                'data' => $data,
            ], 201);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'status' => false,
                'message' => 'Unable to create user.',
                'errors' => [],
            ], 500);
        }
    }

    public function update(UpdateUserRequest $request, int $id): JsonResponse
    {
        try {
            $data = $this->service->update($id, [
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => $request->input('password'),
                'privilege' => $request->input('privilege'),
            ], (int) $request->user()->id);

            return response()->json([
                'status' => true,
                'message' => 'User updated.',
                'data' => $data,
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 422);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'status' => false,
                'message' => 'Unable to update user.',
                'errors' => [],
            ], 500);
        }
    }

    public function updateSubscription(UpdateUserSubscriptionRequest $request, int $id): JsonResponse
    {
        try {
            $data = $this->service->updateSubscription($id, $request->validated(), (int) $request->user()->id);

            return response()->json([
                'status' => true,
                'message' => 'Subscription updated.',
                'data' => $data,
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 422);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'status' => false,
                'message' => 'Unable to update subscription.',
                'errors' => [],
            ], 500);
        }
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        try {
            $this->service->delete($id, (int) $request->user()->id);

            return response()->json([
                'status' => true,
                'message' => 'User deleted.',
                'data' => [],
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 422);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'status' => false,
                'message' => 'Unable to delete user.',
                'errors' => [],
            ], 500);
        }
    }

    public function bulk(\App\Http\Requests\Users\BulkUsersRequest $request): JsonResponse
    {
        try {
            $ids = $request->input('ids', []);
            $action = (string) $request->input('action');
            $actorId = (int) $request->user()->id;

            if ($action === 'delete') {
                $data = $this->service->bulkDelete($ids, $actorId);
                $message = 'Deleted ' . $data['affected'] . ' account' . ($data['affected'] === 1 ? '' : 's') . '.';
                if ($data['skipped'] > 0) {
                    $message .= ' Skipped your own account.';
                }
            } else {
                $data = $this->service->bulkSetPrivilege(
                    $ids,
                    (string) $request->input('privilege'),
                    $actorId
                );
                $label = $data['privilege'] === 'Admin' ? 'Administrator' : 'User';
                $message = 'Updated ' . $data['affected'] . ' account' . ($data['affected'] === 1 ? '' : 's') . ' to ' . $label . '.';
                if ($data['skipped'] > 0) {
                    $message .= ' Skipped your own account.';
                }
            }

            return response()->json([
                'status' => true,
                'message' => $message,
                'data' => $data,
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 422);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'status' => false,
                'message' => 'Bulk action failed.',
                'errors' => [],
            ], 500);
        }
    }
}
