<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotFoundException extends Exception
{
    public int $statusCode;

    public $message;

    public function __construct(int $statusCode=404, string $message = "")
    {
        $this->message = $message;
        $this->statusCode = $statusCode;
    }

    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'status code' => $this->statusCode,
            'message' => $this->message,
        ]);
    }
}
