<?php

namespace App\Http\Controllers\Api\YdayRecap;

use App\Http\Controllers\Controller;
use App\Services\YdayRecap\YdayRecapService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class YdayRecapController extends Controller
{
    public function show(Request $request, YdayRecapService $service): JsonResponse
    {
        $validator = Validator::make($request->query(), [
            'product' => 'nullable|string|in:'.implode(',', array_keys((array) config('yday_recap.products'))),
            'sport' => 'nullable|string|in:'.implode(',', array_keys((array) config('yday_recap.max_age_days'))),
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $input = $validator->validated();
        $data = $service->build($input['product'] ?? null, $input['sport'] ?? null, $request->user());

        // The web page reuses the Blade partials so the markup lives in one place.
        if ($request->boolean('html')) {
            $data['html'] = view('pages.yday-recap._content', ['recap' => $data])->render();
        }

        return response()->json([
            'status' => true,
            'message' => 'Yday recap loaded',
            'data' => $data,
        ]);
    }
}
