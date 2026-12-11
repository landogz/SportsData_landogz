<?php

namespace App\Http\Controllers\Api\Twominutes4d;

use App\Http\Controllers\Controller;
use App\Http\Requests\Twominutes4d\GradeTwominutes4dRequest;
use App\Http\Requests\Twominutes4d\ImportTwominutes4dRequest;
use App\Http\Requests\Twominutes4d\StoreTwominutes4dRecordRequest;
use App\Http\Requests\Twominutes4d\UpdateTwominutes4dRecordRequest;
use App\Http\Requests\Twominutes4d\UpdateTwominutes4dRoleRequest;
use App\Services\Twominutes4d\Twominutes4dBananaSplitsService;
use App\Services\Twominutes4d\Twominutes4dService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Throwable;

class Twominutes4dController extends Controller
{
    public function datatable(Request $request, Twominutes4dService $service): JsonResponse
    {
        $payload = $service->datatable($request->all());

        return response()->json($payload);
    }

    public function import(ImportTwominutes4dRequest $request, Twominutes4dService $service): JsonResponse
    {
        try {
            $data = $service->import(
                $request->file('file'),
                (string) $request->input('sport', 'nba')
            );

            $msg = 'Imported ' . $data['imported'] . ' rows for ' . strtoupper($data['sport']);
            if (! empty($data['schedule_converted'])) {
                $msg .= ' · converted Marc schedule dump (no Rot; Z subjects dropped)';
            }
            if (($data['replace_mode'] ?? '') === 'filename') {
                $msg .= ' · replaced prior file "' . $data['filename'] . '"';
                if (($data['replaced'] ?? 0) > 0) {
                    $msg .= ' (' . $data['replaced'] . ' old rows)';
                }
            } elseif ($data['game_date'] ?? null) {
                $msg .= ' · ' . $data['game_date'];
            }
            $msg .= '.';

            return response()->json([
                'status' => true,
                'message' => $msg,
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
                'message' => 'Import failed.',
                'errors' => [],
            ], 500);
        }
    }

    public function meta(Request $request, Twominutes4dService $service): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => '2mins from 4D meta loaded',
            'data' => $service->pageMeta((string) $request->query('sport', 'nba')),
        ]);
    }

    public function teams(Request $request, Twominutes4dService $service): JsonResponse
    {
        $sport = strtolower(trim((string) $request->query('sport', 'cfb'))) ?: 'cfb';

        return response()->json([
            'status' => true,
            'message' => 'Teams loaded',
            'data' => [
                'sport' => $sport,
                'teams' => $service->teams($sport),
            ],
        ]);
    }

    public function top24(Request $request, Twominutes4dService $service): JsonResponse
    {
        $team = $request->query('team');
        $team = is_string($team) ? $team : null;

        return response()->json([
            'status' => true,
            'message' => 'Top 24 anchor loaded',
            'data' => $service->top24Status($team),
        ]);
    }

    public function bananaSplits(Request $request, Twominutes4dBananaSplitsService $banana): JsonResponse
    {
        $team = trim((string) $request->query('team', ''));
        if ($team === '') {
            return response()->json([
                'status' => false,
                'message' => 'Team is required.',
                'errors' => ['team' => ['Team is required.']],
            ], 422);
        }

        $week = $request->filled('week') ? (int) $request->query('week') : null;
        $from = $request->query('from');
        $to = $request->query('to');
        $from = is_string($from) && $from !== '' ? $from : null;
        $to = is_string($to) && $to !== '' ? $to : null;

        $data = $banana->forTeam(
            (string) $request->query('sport', 'cfb'),
            $team,
            (string) $request->query('type', 'ats'),
            $week,
            $from,
            $to
        );

        return response()->json([
            'status' => true,
            'message' => 'Banana splits loaded',
            'data' => $data,
        ]);
    }

    public function store(StoreTwominutes4dRecordRequest $request, Twominutes4dService $service): JsonResponse
    {
        try {
            $data = $service->store($request->validated());

            return response()->json([
                'status' => true,
                'message' => 'Row added.',
                'data' => $data,
            ], 201);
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
                'message' => 'Unable to add row.',
                'errors' => [],
            ], 500);
        }
    }

    public function update(
        UpdateTwominutes4dRecordRequest $request,
        string $uuid,
        Twominutes4dService $service
    ): JsonResponse {
        try {
            $data = $service->update($uuid, $request->validated());

            return response()->json([
                'status' => true,
                'message' => 'Row updated.',
                'data' => $data,
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 404);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'status' => false,
                'message' => 'Unable to update row.',
                'errors' => [],
            ], 500);
        }
    }

    public function destroy(string $uuid, Twominutes4dService $service): JsonResponse
    {
        try {
            $service->destroy($uuid);

            return response()->json([
                'status' => true,
                'message' => 'Row deleted.',
                'data' => [],
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 404);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'status' => false,
                'message' => 'Unable to delete row.',
                'errors' => [],
            ], 500);
        }
    }

    public function grade(GradeTwominutes4dRequest $request, Twominutes4dService $service): JsonResponse
    {
        try {
            $data = $service->grade(
                (string) $request->input('sport'),
                $request->filled('sport_week') ? (int) $request->input('sport_week') : null,
                $request->input('game_date')
            );

            $msg = 'Graded ' . $data['graded'] . ' · skipped ' . $data['skipped'];
            if (($data['discarded'] ?? 0) > 0) {
                $msg .= ' · discarded xx-3 ' . $data['discarded'];
            }

            return response()->json([
                'status' => true,
                'message' => $msg . '.',
                'data' => $data,
            ]);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'status' => false,
                'message' => 'Grade failed.',
                'errors' => [],
            ], 500);
        }
    }

    public function updateRole(
        UpdateTwominutes4dRoleRequest $request,
        string $uuid,
        Twominutes4dService $service
    ): JsonResponse {
        try {
            $data = $service->updateRole($uuid, $request->input('role'));

            return response()->json([
                'status' => true,
                'message' => 'Role updated.',
                'data' => $data,
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 404);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'status' => false,
                'message' => 'Unable to update role.',
                'errors' => [],
            ], 500);
        }
    }
}
