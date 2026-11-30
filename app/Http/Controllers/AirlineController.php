<?php

namespace App\Http\Controllers;

use App\Http\Requests\AirlineMealRequest;
use App\Http\Requests\AirlineRequest;
use App\Http\Resources\AirlineMealResource;
use App\Http\Resources\AirlineResource;
use App\Models\Airline;
use App\Models\Airline_meal;

class AirlineController extends Controller
{
    public function create(AirlineRequest $request)
    {
        $airline = Airline::create($request->validated());

        return $this->created(new AirlineResource($airline));
    }

    public function addMeal(AirlineMealRequest $request)
    {
        $meal = Airline_meal::create($request->validated());

        return $this->created(new AirlineMealResource($meal));

    }
}
