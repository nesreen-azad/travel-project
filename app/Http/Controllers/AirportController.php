<?php

namespace App\Http\Controllers;

use App\Http\Requests\AirportRequest;
use App\Http\Resources\AirportResource;
use App\Models\Airport;
use App\Models\Location;

class AirportController extends Controller
{
    public function create(AirportRequest $request)
    {
        $airport = Airport::create($request->validated());
        return $this->created(new AirportResource($airport));

    }

    public function addLocation(string $lang, string $lat)
    {
        $location = Location::create([
            'lang' => $lang,
            'lat' => $lat,
        ]);

        return $this->created($location);
    }
}
