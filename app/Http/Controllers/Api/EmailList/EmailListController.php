<?php

namespace App\Http\Controllers\Api\EmailList;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmailList\BulkEmailListRequest;
use App\Services\EmailList\EmailListService;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;
use Throwable;

class EmailListController extends Controller
{
    public function __construct(
        private EmailListService $service
    ) {}

    public function bulk(BulkEmailListRequest $request): JsonResponse
    {
        try {
            $data = $this->service->bulkDelete($request->input('ids', []));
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
                'message' => 'Bulk action failed.',
                'errors' => [],
            ], 500);
        }

        $count = (int) ($data['affected'] ?? 0);

        return response()->json([
            'status' => true,
            'message' => 'Removed '.$count.' recipient'.($count === 1 ? '' : 's').'.',
            'data' => $data,
        ]);
    }
}
