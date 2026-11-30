<?php

namespace App\Http\Resources;

use App\Models\Flight;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FlightWeightResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'flight_id' => Flight::select('id', 'flight_date')->where('id', $this->flight_id)->first()->toArray(),
            'handbag' => $this->handbag,
            'lagage' => $this->lagage,
            'price' => $this->price,
        ];
    }
}
