<?php

namespace App\Http\Controllers;

use App\Http\Requests\AirportRequest;
use App\Http\Resources\AirportResource;
use App\Models\Airport;
use Illuminate\Http\JsonResponse;

class AirportController extends Controller
{
    public function create(AirportRequest $request): JsonResponse
    {
        return $this->success(new AirportResource(Airport::create($request->validated())));

    }
}
