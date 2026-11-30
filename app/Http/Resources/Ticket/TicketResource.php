<?php

namespace App\Http\Resources\Ticket;

use App\Models\Airline_meal;
use App\Models\Flight_weight;
use App\Models\Passenger;
use App\Models\Plane_seat;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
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
        'pnr'=>$this->pnr,
        'passenger'=>Passenger::select('id','first_name','last_name','passport_no')->where('id',$this->passenger_id)->first()->toArray(),
        'meal'=>Airline_meal::select('id','name','content','amount')->where('id',$this->meal_id)->first()->toArray(),
        'seat_number'=>Plane_seat::select('id','seat_no','class','price')->where('id',$this->seat_number)->first()->toArray(),
        'weight'=>Flight_weight::select('id','handbag','lagage','price')->where('id',$this->weight_id)->first()->toArray(),
        'extra_weight'=>$this->extra_weight,
        'price'=>$this->price,
        'notes'=>$this->notes,
        ];
    }
}
