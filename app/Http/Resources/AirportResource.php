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
            'name' => $this->name,
            'code' => $this->code,
            'lang' =>$this->lang,
            'lat'  =>$this->lat,
            'city' =>$this->city?->name,
        ];
    }
}
