<?php

namespace App\Http\Controllers;

use App\Http\Requests\Passenger\PassengerRequest;
use App\Http\Requests\Passenger\UpdatePassengerRequest;
use App\Http\Resources\Passenger\PassengerResource;
use App\Models\Passenger;
use Illuminate\Http\JsonResponse;

class PassengerController extends Controller
{
    public function index(): JsonResponse
    {
        return $this->success(PassengerResource::collection(Passenger::paginate()));
    }

    public function store(PassengerRequest $request): JsonResponse
    {
        return $this->success(new PassengerResource(Passenger::create($request->validated())));
    }

    public function update(UpdatePassengerRequest $request, Passenger $passenger): JsonResponse
    {
        return $this->success(new PassengerResource($passenger->update($request->validated())));
    }
}
