<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\JsonResponse;
use Throwable;

/**
 * The standard { status, message, data } / { status, message, errors } envelope.
 *
 * Wrapping the work also means a thrown exception becomes a 422 with a usable
 * message instead of leaking a stack trace to the browser.
 */
trait RespondsWithEnvelope
{
    protected function envelope(callable $work, string $message, int $errorStatus = 422): JsonResponse
    {
        try {
            return response()->json([
                'status' => true,
                'message' => $message,
                'data' => $work(),
            ]);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], $errorStatus);
        }
    }
}
