<?php

namespace App\Services\Picks;

use App\Repositories\Picks\PicksGradingRepository;
use App\Repositories\Picks\PicksRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PicksGradingService
{
    public function __construct(
        protected PicksRepository $picks,
        protected PicksGradingRepository $grading,
        protected PicksSportsDataGradingService $autoGrade
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function pageMeta(): array
    {
        $status = $this->picks->connectionStatus();

        return [
            'connectionError' => ! $status['ok'],
            'connectionMessage' => $status['message'],
            'leagues' => $status['ok'] ? $this->grading->leagues() : [],
            'experts' => $status['ok'] ? $this->picks->expertsForDropdown() : [],
            'ratingTypes' => ['REG', 'STRONG', 'TOPPLAY', 'TOP PLAY'],
            // PENDING stays off the list until graded — not a selectable result filter.
            'results' => ['WIN', 'LOSS', 'PUSH', 'NO PLAY'],
            'wagers' => ['GAME', 'DRAW', 'TOTAL', 'TEAM TOTAL'],
        ];
    }

    /**
     * @return array{status: bool, message: string, data?: array<string, mixed>, errors?: array<string, mixed>}
     */
    public function datatable(Request $request): array
    {
        $draw = (int) $request->input('draw', 1);
        $status = $this->picks->connectionStatus();
        if (! $status['ok']) {
            // Soft empty so DataTables clears "Loading…" instead of hanging on 422.
            return [
                'status'  => true,
                'message' => $status['message'] ?: 'Picks database unavailable.',
                'data'    => [
                    'draw'            => $draw,
                    'recordsTotal'    => 0,
                    'recordsFiltered' => 0,
                    'rows'            => [],
                    'unavailable'     => true,
                ],
            ];
        }

        try {
            $this->autoGrade->tryAutoGenerate('AUTO');

            $filters = $this->filtersFromRequest($request);
            $result = $this->grading->datatable($filters);

            return [
                'status'  => true,
                'message' => 'Grading results loaded.',
                'data'    => [
                    'draw'            => $draw,
                    'recordsTotal'    => $result['total'],
                    'recordsFiltered' => $result['filtered'],
                    'rows'            => array_map(fn ($row) => $this->mapRow($row), $result['rows']),
                ],
            ];
        } catch (\Throwable $e) {
            return [
                'status'  => true,
                'message' => config('app.debug')
                    ? $e->getMessage()
                    : 'Unable to load grading results.',
                'data'    => [
                    'draw'            => $draw,
                    'recordsTotal'    => 0,
                    'recordsFiltered' => 0,
                    'rows'            => [],
                    'unavailable'     => true,
                ],
            ];
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function filtersFromRequest(Request $request): array
    {
        $columns = [
            0  => 'created_date',
            1  => 'sport_label',
            2  => 'expert_name',
            3  => 'selected_element',
            4  => 'rating_type',
            5  => 'rot_id',
            6  => 'team_name',
            7  => 'score',
            8  => 'element_value',
            9  => 'outcome_wl',
            10 => 'rating_number',
            11 => 'profit',
        ];

        $orderColumn = 'created_date';
        $orderDir = 'desc';
        $orders = $request->input('order', []);
        if (is_array($orders) && isset($orders[0]) && is_array($orders[0])) {
            $idx = (int) ($orders[0]['column'] ?? 0);
            $orderColumn = $columns[$idx] ?? 'created_date';
            $orderDir = strtolower((string) ($orders[0]['dir'] ?? 'desc'));
        }

        $dateFrom = $this->parseFilterDate($request->input('date_from') ?? $request->input('event_date_from'));
        $dateTo = $this->parseFilterDate($request->input('date_to') ?? $request->input('event_date_to'));

        return [
            'date_from'    => $dateFrom,
            'date_to'      => $dateTo,
            'sport'        => $request->input('sport'),
            'result'       => $request->input('result'),
            'rating_type'  => $request->input('rating_type'),
            'wager'        => $request->input('wager'),
            'expert'       => $request->input('expert'),
            'search'       => $this->extractSearch($request),
            'start'        => (int) $request->input('start', 0),
            'length'       => (int) $request->input('length', 10),
            'order_column' => $orderColumn,
            'order_dir'    => $orderDir,
        ];
    }

    private function extractSearch(Request $request): string
    {
        $value = $request->input('search.value');
        if (is_string($value) || is_numeric($value)) {
            return trim((string) $value);
        }

        $search = $request->input('search');
        if (is_array($search) && array_key_exists('value', $search)) {
            return trim((string) $search['value']);
        }

        return '';
    }

    private function parseFilterDate(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            return Carbon::parse((string) $value)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function mapRow(object $row): array
    {
        $ratingType = strtoupper((string) ($row->rating_type ?? ''));
        if ($ratingType === 'TOPPLAY') {
            $ratingType = 'TOP PLAY';
        }

        $outcome = strtoupper((string) ($row->outcome_wl ?? ''));
        $event = strtoupper((string) ($row->selected_element ?? '')) === 'DRAW'
            ? $this->drawEventLabel((string) ($row->element_value ?? ''))
            : (string) ($row->team_name ?? '');

        return [
            'pick_id'     => (int) ($row->pick_id ?? 0),
            'date'        => $row->event_datetime
                ? Carbon::parse((string) $row->event_datetime)->format('d/m/y')
                : '—',
            'sport'       => (string) ($row->sport_label ?? $row->sport ?? '—'),
            'expert'      => (string) ($row->expert_name ?? '—'),
            'wager'       => (string) ($row->selected_element ?? '—'),
            'type'        => $ratingType ?: '—',
            'rot'         => (string) ($row->rot_id ?? '—'),
            'event'       => $event,
            'score'       => (string) ($row->score ?? '—'),
            'value'       => $this->formatValueLine($row),
            'result'      => $outcome ?: '—',
            'result_tone' => $this->resultTone($outcome),
            'rating'      => (int) ($row->rating_number ?? 0),
            'profit'      => (int) ($row->profit ?? 0),
            'profit_tone' => ((int) ($row->profit ?? 0)) >= 0 ? 'win' : 'loss',
        ];
    }

    private function drawEventLabel(string $elementValue): string
    {
        $parts = preg_split('/\s+/', trim($elementValue)) ?: [];
        $label = $parts[1] ?? $elementValue;

        return trim($label).' Draw';
    }

    private function formatValueLine(object $row): string
    {
        $element = trim((string) ($row->element_value ?? ''));
        $juice = $this->formatJuice($row->juice ?? null);

        return trim($element.' '.$juice);
    }

    private function formatJuice(mixed $juice): string
    {
        if ($juice === null || $juice === '') {
            return '';
        }

        $raw = (string) $juice;
        $numeric = (int) ltrim($raw, '+-');
        if (in_array($numeric, [100, 110], true)) {
            return '';
        }

        return $raw;
    }

    /**
     * The colour the Grading Results board paints a result in.
     *
     * Two grading vocabularies reach this. The Experts app writes the long
     * form — WIN / LOSS / PUSH / NO PLAY — and the picks database carries the
     * short one, W / L / P. This only knew the long form, so every settled
     * row fell through to 'pending' and the public board painted every win,
     * loss and push in the orange it uses for "not graded yet". The text
     * column still read W or L, so it looked like a styling quirk rather than
     * a board that had stopped telling the truth about the record.
     *
     * `CollectPawHolds` normalises the same pair before deciding whether to
     * take someone's money. Keep both lists in step: a vocabulary either side
     * does not recognise is how that bug and this one both happened.
     */
    private function resultTone(string $outcome): string
    {
        return match (strtoupper(trim($outcome))) {
            'WIN', 'W'                        => 'win',
            'LOSS', 'L'                       => 'loss',
            'PUSH', 'P'                       => 'push',
            'NO PLAY', 'NOPLAY', 'NO_PLAY', 'N' => 'noplay',
            default                           => 'pending',
        };
    }
}
