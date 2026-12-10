<?php

namespace App\Http\Controllers\Picks;

use App\Http\Controllers\Controller;
use App\Models\Picks\PicksOrder;
use App\Services\Picks\SalesLedgerService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The sales ledger page.
 *
 * Admin only: it shows every member's purchases and what they paid.
 */
class PicksSalesPageController extends Controller
{
    public function __construct(
        private SalesLedgerService $ledger
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['status', 'purchase_type', 'reported', 'q', 'days']);

        return view('auth.admin.picks-sales.index', [
            'orders' => $this->ledger->page($filters),
            'summary' => $this->ledger->summary($filters),
            'ledger' => $this->ledger,
            'filters' => $filters,
            'statuses' => [
                PicksOrder::STATUS_PENDING,
                PicksOrder::STATUS_AUTHORIZED,
                PicksOrder::STATUS_CAPTURED,
                PicksOrder::STATUS_VOIDED,
                PicksOrder::STATUS_REFUNDED,
                PicksOrder::STATUS_FAILED,
            ],
        ]);
    }
}
