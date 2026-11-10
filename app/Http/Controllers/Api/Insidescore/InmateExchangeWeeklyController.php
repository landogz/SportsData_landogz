<?php

namespace App\Http\Controllers\Api\Insidescore;

use App\Http\Controllers\Controller;
use App\Services\Insidescore\InmateExchangeExportService;
use App\Services\Insidescore\InmateExchangeWeeklyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InmateExchangeWeeklyController extends Controller
{
    public function __construct(
        private InmateExchangeWeeklyService $service
    ) {}

    /**
     * Generate NFL + CFB Weekly Updates (Bowl excluded) for inmate automation.
     * Same slate as /insidescore/inmate-exchange Weekly Update buttons.
     *
     * Query:
     *   ?league=NFL
     *   ?league=NCAAFB  (or CFB)
     *   ?leagues[]=NFL&leagues[]=NCAAFB  (default: both)
     */
    public function index(Request $request): JsonResponse
    {
        $leagues = $this->resolveLeagues($request);
        $data = $this->service->generate($leagues);

        $emptyCount = count(array_filter($data['updates'], static fn (array $u) => ! empty($u['empty'])));
        $message = $emptyCount === count($data['updates']) && count($data['updates']) > 0
            ? 'Inmate Exchange Weekly Updates generated (empty — no game rows).'
            : 'Inmate Exchange Weekly Updates generated (NFL + CFB; Bowl excluded).';

        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $data,
        ]);
    }

    /**
     * @return list<string>|null
     */
    private function resolveLeagues(Request $request): ?array
    {
        $raw = $request->query('leagues', $request->input('leagues'));
        if (is_array($raw) && $raw !== []) {
            return array_values(array_map('strval', $raw));
        }

        $single = trim((string) $request->query('league', $request->input('league', '')));
        if ($single === '') {
            return null;
        }

        $export = app(InmateExchangeExportService::class);
        $parts = preg_split('/\s*,\s*/', $single) ?: [];
        $out = [];
        foreach ($parts as $part) {
            $key = $export->normalizeWeeklyLeague($part);
            if ($key !== null) {
                $out[] = $key;
            }
        }

        return $out === [] ? null : $out;
    }
}
