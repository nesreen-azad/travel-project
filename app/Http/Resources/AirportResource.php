<?php

namespace App\Http\Resources;

use App\Models\City;
use App\Models\Country;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AirportResource extends JsonResource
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
            'location_id' =>Location::select('id','lang','lat')->where('id', $this->location_id)->first()->toArray(),
            'name' => $this->name,
            'code' => $this->code,
            'city' => City::where('id',$this->city_id)->first()->name,
        ];
    }
}
