<?php

namespace App\Http\Controllers\Api\TwoMinsAdmin;

use App\Http\Controllers\Concerns\RespondsWithEnvelope;
use App\Http\Controllers\Controller;
use App\Http\Requests\TwoMinsAdmin\UpdateTwoMinsPanelRequest;
use App\Services\TwoMinsAdmin\TwoMinsAdminService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * The win-loss panel above the board.
 *
 * Reads come from the 2 Mins ledger; writes go back to it through the audited
 * ledger service, so the panel and /twominutes_overall can never disagree.
 */
class TwoMinsPanelController extends Controller
{
    use RespondsWithEnvelope;

    public function __construct(private TwoMinsAdminService $service) {}

    public function show(Request $request): JsonResponse
    {
        return $this->envelope(
            fn () => $this->service->panel(
                (string) $request->get('sport', 'nfl'),
                (string) $request->get('day', 'today')
            ),
            'Panel loaded.'
        );
    }

    public function update(UpdateTwoMinsPanelRequest $request): JsonResponse
    {
        $data = $request->validated();

        return $this->envelope(
            fn () => $this->service->savePanelDay(
                $data['sport'],
                $data['day'] ?? 'today',
                [
                    'win' => $data['win'],
                    'loss' => $data['loss'],
                    'profit' => $data['profit'],
                ]
            ),
            'Win-loss saved.'
        );
    }
}
