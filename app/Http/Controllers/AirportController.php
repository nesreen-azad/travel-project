<?php

namespace App\Http\Controllers;

use App\Http\Requests\AirportRequest;
use App\Http\Resources\AirportResource;
use App\Models\Airport;
use App\Models\Location;
use Illuminate\Http\JsonResponse;

class AirportController extends Controller
{
    public function create(AirportRequest $request):JsonResponse
    {
        $airport = Airport::create($request->validated());
        return $this->created(new AirportResource($airport));

    }

    public function addLocation(string $lang, string $lat):JsonResponse
    {
        $location = Location::create([
            'lang' => $lang,
            'lat' => $lat,
        ]);

        return $this->created($location);
    }
}
