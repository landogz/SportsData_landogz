<?php

namespace App\Http\Controllers\Api\MemberPromo;

use App\Http\Controllers\Controller;
use App\Http\Requests\MemberPromo\StoreMemberPromoRequest;
use App\Http\Requests\MemberPromo\UpdateMemberPromoRequest;
use App\Services\MemberPromo\MemberPromoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Throwable;

class MemberPromoController extends Controller
{
    public function __construct(
        protected MemberPromoService $service
    ) {
    }

    public function datatable(Request $request): JsonResponse
    {
        return response()->json($this->service->datatable($request->all()));
    }

    public function show(string $uuid): JsonResponse
    {
        try {
            return response()->json([
                'status' => true,
                'message' => 'Promo loaded.',
                'data' => $this->service->show($uuid),
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'errors' => []], 404);
        }
    }

    public function store(StoreMemberPromoRequest $request): JsonResponse
    {
        try {
            $data = $this->service->create($request->validated(), (int) $request->user()->id);

            return response()->json([
                'status' => true,
                'message' => 'Promo created.',
                'data' => $data,
            ], 201);
        } catch (Throwable $e) {
            report($e);

            return response()->json(['status' => false, 'message' => 'Unable to create promo.', 'errors' => []], 500);
        }
    }

    public function update(UpdateMemberPromoRequest $request, string $uuid): JsonResponse
    {
        try {
            $data = $this->service->update($uuid, $request->validated());

            return response()->json([
                'status' => true,
                'message' => 'Promo updated.',
                'data' => $data,
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'errors' => []], 404);
        } catch (Throwable $e) {
            report($e);

            return response()->json(['status' => false, 'message' => 'Unable to update promo.', 'errors' => []], 500);
        }
    }

    public function destroy(string $uuid): JsonResponse
    {
        try {
            $this->service->destroy($uuid);

            return response()->json(['status' => true, 'message' => 'Promo removed.', 'data' => []]);
        } catch (InvalidArgumentException $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'errors' => []], 404);
        }
    }
}
