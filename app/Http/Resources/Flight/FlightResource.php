<?php

namespace App\Http\Resources\Flight;

use App\Http\Resources\AirportResource;
use App\Http\Resources\PlaneResource;
use App\Models\Airport;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FlightResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=>$this->id,
            'plane'=>PlaneResource::make($this->whenLoaded('plane')),
            'from_airport'=>AirportResource::make(Airport::find($this->from_airport)),
            'to_airport'=>AirportResource::make(Airport::find($this->to_airport)),
            'flight_date'=>$this->flight_date,
            'duration'=>$this->duration,
            'arrivel'=>$this->arrivel,
        ];
    }
}
