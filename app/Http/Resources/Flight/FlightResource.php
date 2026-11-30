<?php

namespace App\Http\Resources\Flight;

use App\Http\Resources\PlaneResource;
use App\Models\Airport;
use App\Models\Plane;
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
            'plane'=> PlaneResource::collection(Plane::where('id',$this->plane_id)->get()),//Plane::select('id','code')->where('id',$this->plane_id)->first()->toArray(),//$this->plane_id,
            'from_airport'=>Airport::select('id','code')->where('id',$this->from_airport)->first()->toArray(),//$this->from_airport,
            'to_airport'=>Airport::select('id','code')->where('id',$this->to_airport)->first()->toArray(),
            'flight_date'=>$this->flight_date,
            'duration'=>$this->duration,
            'arrivel'=>$this->arrivel,
        ];
    }
}
