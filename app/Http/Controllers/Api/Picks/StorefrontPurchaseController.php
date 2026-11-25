<?php

namespace App\Http\Controllers\Api\Picks;

use App\Http\Controllers\Controller;
use App\Services\Picks\StorefrontCatalogueService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StorefrontPurchaseController extends Controller
{
    public function __construct(
        private StorefrontCatalogueService $catalogue
    ) {}

    public function record(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order_ref' => 'nullable|string|max:64',
            'member_ref' => 'nullable|string|max:64',
            'pick_id' => 'nullable',
            'group_key' => 'nullable|string|max:64',
            'purchase_type' => 'required|string|in:PAW,PREPAID',
            'amount_cents' => 'required|integer|min:0',
            'currency' => 'nullable|string|max:8',
            'payment_ref' => 'nullable|string|max:128',
            'channel' => 'nullable|string|in:card,token,paw',
            // Grade-challenge wedge (Marc): buy time · last hour · closing line
            'play' => 'nullable|string|max:255',
            'rating_number' => 'nullable|integer|min:0|max:5',
            'rating_type' => 'nullable|string|max:32',
            'bought_at' => 'nullable|string|max:64',
            'last_hour' => 'nullable|string|max:128',
            'closing_line' => 'nullable|string|max:128',
        ]);

        $user = Auth::user();
        // Always bind member from session — never trust client member_ref.
        $validated['member_ref'] = $user
            ? (string) ($user->id ?? $user->email ?? 'member')
            : 'guest';

        $result = $this->catalogue->recordPurchase($validated);

        return response()->json([
            'status' => $result['status'],
            'message' => $result['message'],
            'data' => $result['data'],
        ], $result['status'] ? 201 : 422);
    }

    public function help(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:120',
            'pick_id' => 'nullable',
            'note' => 'nullable|string|max:500',
            'play' => 'nullable|string|max:255',
            'rating_number' => 'nullable|integer|min:0|max:5',
            'rating_type' => 'nullable|string|max:32',
            'bought_at' => 'nullable|string|max:64',
            'last_hour' => 'nullable|string|max:128',
            'closing_line' => 'nullable|string|max:128',
        ]);

        $user = Auth::user();
        if ($user) {
            $validated['member_ref'] = (string) ($user->id ?? $user->email ?? '');
            if (empty($validated['name'])) {
                $validated['name'] = (string) ($user->name ?? $user->email ?? 'Member');
            }
        }

        $result = $this->catalogue->askForHelp($validated);

        return response()->json([
            'status' => true,
            'message' => $result['message'],
            'data' => $result['data'],
        ]);
    }
}
