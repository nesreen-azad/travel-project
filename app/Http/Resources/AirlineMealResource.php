<?php

namespace App\Http\Resources;

use App\Models\Airline;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AirlineMealResource extends JsonResource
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
            'content' => $this->content,
            'airline' =>Airline::where('id',$this->airline_id)->first()->name,
            'amount' => $this->amount,
            'price' => $this->price,
        ];
    }
}
