<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

trait ApiGenelarResponse
{
    protected function success(mixed $data = []): JsonResponse
    {
        return response()->json([$data], Response::HTTP_OK);
    }

    protected function error(int $statusCode): JsonResponse
    {
        return response()->json($statusCode);
    }
}
