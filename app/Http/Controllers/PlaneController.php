<?php

namespace App\Http\Controllers;

use App\Http\Requests\PlaneRequest;
use App\Http\Requests\PlaneSeatRequest;
use App\Http\Resources\PlaneResource;
use App\Http\Resources\PlaneSeatResource;
use App\Models\Airline;
use App\Models\Plane;
use App\Models\Plane_seat;

class PlaneController extends Controller
{
    public function create(PlaneRequest $requet)
    {
        $validated = $requet->validated();
        $airline = Airline::findOrFail($validated['airline_id']);
        $plane = Plane::create($validated);

        return $this->created(new PlaneResource($plane));
    }

    public function addSeat(PlaneSeatRequest $request)
    {
        $planeSeat = Plane_seat::create($request->validated());

        return $this->created(new PlaneSeatResource($planeSeat));
    }
}
