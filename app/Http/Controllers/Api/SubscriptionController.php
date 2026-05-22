<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubscriptionRequest;
use App\Services\SubscriptionService;
use Illuminate\Http\JsonResponse;

class SubscriptionController extends Controller
{
    public function __invoke(StoreSubscriptionRequest $request, SubscriptionService $service): JsonResponse
    {
        $result = $service->subscribe(
            $request->validated('url'),
            $request->validated('email'),
        );

        return response()->json([
            'success' => true,
            'data' => ['status' => $result->name],
            'message' => $result->message(),
        ], $result->httpStatus());
    }
}
