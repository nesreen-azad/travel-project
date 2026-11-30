<?php

namespace App\Http\Controllers;

use App\Http\Requests\Passenger\PassengerRequest;
use App\Http\Requests\Passenger\UpdatePassengerRequest;
use App\Http\Resources\Passenger\PassengerResource;
use App\Models\Passenger;

// use App\Traits\ApiGenelarResponse;

class PassenerController extends Controller
{
    // use ApiGenelarResponse;

    public function index()
    {
        $passengers = Passenger::paginate(10);
        

        return $this->success(PassengerResource::collection($passengers));
    }

    public function store(PassengerRequest $request)
    {
        $validated = $request->validated();

        if (! empty(Passenger::where('passport_no', $validated['passport_no'])->first())) {
            return $this->coreResponse(false, 'the passenger is already exist', null, null, 403);
        }

        $passenger = Passenger::create($validated);

        return $this->created(new PassengerResource($passenger), 'created successfully.');
    }

    public function update(UpdatePassengerRequest $request, $passenger)
    {
        //dd( $passenger);
        Passenger::where('id',$passenger)->update($request->validated());
        $passengerData=Passenger::where('id',$passenger)->first();

        return $this->success(new PassengerResource($passengerData), 'update successfully');
    }

    // public function destroy($id)
    // {
    //     $passenger = Passenger::find($id);
    //     if (empty($passenger)) {
    //         return $this->coreResponse(false, 'the passenger is not exist', null, null, 404);
    //     }

    //     $passenger->delete();

    //     return $this->noContent('deleted successfully');
    // }
}
