<?php

namespace App\Http\Controllers\Api\TwoMinutesOverall;

use App\Http\Controllers\Concerns\RespondsWithEnvelope;
use App\Http\Controllers\Controller;
use App\Http\Requests\TwoMinutesOverall\StoreTwoMinutesOverallRequest;
use App\Http\Requests\TwoMinutesOverall\UpdateDefaultSportRequest;
use App\Http\Requests\TwoMinutesOverall\UpdateTwoMinutesOverallRequest;
use App\Services\TwoMinutesOverall\TwoMinutesOverallService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TwoMinutesOverallController extends Controller
{
    use RespondsWithEnvelope;

    public function __construct(private TwoMinutesOverallService $service) {}

    public function index(Request $request): JsonResponse
    {
        $season = $request->filled('season') ? (int) $request->get('season') : null;

        return $this->envelope(
            fn () => $this->service->index(
                $request->get('sport'),
                $season,
                $request->get('type')
            ),
            'Ledger loaded.'
        );
    }

    public function show(int $id): JsonResponse
    {
        return $this->envelope(
            fn () => $this->service->show($id),
            'Entry loaded.'
        );
    }

    public function store(StoreTwoMinutesOverallRequest $request): JsonResponse
    {
        return $this->envelope(
            fn () => $this->service->store($request->validated()),
            'Report added.',
            422
        );
    }

    public function update(UpdateTwoMinutesOverallRequest $request, int $id): JsonResponse
    {
        return $this->envelope(
            fn () => $this->service->update($id, $request->validated()),
            'Report updated.',
            422
        );
    }

    public function destroy(int $id): JsonResponse
    {
        return $this->envelope(function () use ($id) {
            $this->service->destroy($id);

            return ['id' => $id];
        }, 'Report deleted.', 422);
    }

    public function defaultSport(): JsonResponse
    {
        return $this->envelope(
            fn () => $this->service->defaultSport(),
            'Default sport loaded.'
        );
    }

    public function saveDefaultSport(UpdateDefaultSportRequest $request): JsonResponse
    {
        return $this->envelope(
            fn () => $this->service->saveDefaultSport($request->validated()['sport']),
            'Default sport saved.'
        );
    }
}
