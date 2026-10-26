<?php

namespace App\Http\Controllers\Api\RomperMarquee;

use App\Http\Controllers\Controller;
use App\Http\Requests\RomperMarquee\UpdateRomperMarqueeFeaturedLineRequest;
use App\Services\RomperMarquee\RomperMarqueeFeaturedLineService;
use Illuminate\Http\JsonResponse;

class RomperMarqueeFeaturedLineController extends Controller
{
    public function __construct(
        private RomperMarqueeFeaturedLineService $featuredLine
    ) {}

    public function show(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => 'Featured pick line loaded',
            'data' => $this->featuredLine->get(),
        ]);
    }

    public function update(UpdateRomperMarqueeFeaturedLineRequest $request): JsonResponse
    {
        $data = $this->featuredLine->save($request->validated());

        return response()->json([
            'status' => true,
            'message' => 'Featured pick line saved',
            'data' => $data,
        ]);
    }
}
