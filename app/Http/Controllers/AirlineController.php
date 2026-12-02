<?php

namespace App\Http\Controllers;

use App\Http\Requests\Airline\AirlineMealRequest;
use App\Http\Requests\Airline\AirlineRequest;
use App\Http\Resources\AirlineMealResource;
use App\Http\Resources\AirlineResource;
use App\Models\Airline;
use App\Models\Airline_meal;
use Illuminate\Http\JsonResponse;

class AirlineController extends Controller
{
    public function create(AirlineRequest $request): JsonResponse
    {
        return $this->success(new AirlineResource(Airline::create($request->validated())));
    }

    public function addMeal(AirlineMealRequest $request): JsonResponse
    {
        return $this->success(new AirlineMealResource(Airline_meal::create($request->validated())));

    }
}
