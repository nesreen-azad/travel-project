<?php

namespace App\Http\Controllers;

use App\Http\Requests\Passenger\PassengerRequest;
use App\Http\Requests\Passenger\UpdatePassengerRequest;
use App\Http\Resources\Passenger\PassengerResource;
use App\Models\Passenger;
use Illuminate\Http\JsonResponse;

class PassengerController extends Controller
{
    public function index():JsonResponse
    {
        $passengers = Passenger::paginate(10);

        return $this->success(PassengerResource::collection($passengers));
    }

    public function store(PassengerRequest $request):JsonResponse
    {
        $validated = $request->validated();

        if (! empty(Passenger::where('passport_no', $validated['passport_no'])->first())) {
            return $this->coreResponse(false, 403);
        }

        $passenger = Passenger::create($validated);

        return $this->created(new PassengerResource($passenger));
    }

    public function update(UpdatePassengerRequest $request, string $passenger):JsonResponse
    {
        Passenger::where('id', $passenger)->update($request->validated());
        $passengerData = Passenger::where('id', $passenger)->first();

        return $this->success(new PassengerResource($passengerData));
    }
}
