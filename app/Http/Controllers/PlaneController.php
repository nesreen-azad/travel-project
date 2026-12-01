<?php

namespace App\Http\Controllers;

use App\Http\Requests\Plane\PlaneRequest;
use App\Http\Requests\Plane\PlaneSeatRequest;
use App\Http\Resources\PlaneResource;
use App\Http\Resources\PlaneSeatResource;
use App\Models\Airline;
use App\Models\Plane;
use App\Models\Plane_seat;
use Illuminate\Http\JsonResponse;

class PlaneController extends Controller
{
    public function create(PlaneRequest $request):JsonResponse
    {
        $airline = Airline::findOrFail($request->airline_id);
        $plane = Plane::create($request->validated());

        return $this->created(new PlaneResource($plane));
    }

    public function addSeat(PlaneSeatRequest $request):JsonResponse
    {
        $planeSeat = Plane_seat::create($request->validated());

        return $this->created(new PlaneSeatResource($planeSeat));
    }
}
