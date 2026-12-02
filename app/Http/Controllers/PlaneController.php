<?php

namespace App\Http\Controllers;

use App\Http\Requests\Plane\PlaneRequest;
use App\Http\Requests\Plane\PlaneSeatRequest;
use App\Http\Resources\PlaneResource;
use App\Http\Resources\PlaneSeatResource;
use App\Models\Plane;
use App\Models\Plane_seat;
use Illuminate\Http\JsonResponse;

class PlaneController extends Controller
{
    public function create(PlaneRequest $request):JsonResponse
    {
        return $this->success(new PlaneResource( Plane::create($request->validated())));
    }

    public function addSeat(PlaneSeatRequest $request):JsonResponse
    {
        return $this->success(new PlaneSeatResource(Plane_seat::create($request->validated())));
    }
}
