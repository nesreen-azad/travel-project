<?php

namespace App\Http\Resources\Ticket;

use App\Http\Resources\AirlineMealResource;
use App\Http\Resources\FlightWeightResource;
use App\Http\Resources\Passenger\PassengerResource;
use App\Http\Resources\PlaneSeatResource;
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
        'passenger'=>  PassengerResource::make($this->whenLoaded('passenger')),
        'meal'=>AirlineMealResource::make($this->whenLoaded('meal')),
        'seat_number'=>PlaneSeatResource::make($this->whenLoaded('seate_number')),
        'weight'=>FlightWeightResource::make($this->whenLoaded('weight')),
        'extra_weight'=>$this->extra_weight,
        'price'=>$this->price,
        'notes'=>$this->notes,
        ];
    }
}
