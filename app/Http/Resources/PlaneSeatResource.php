<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlaneSeatResource extends JsonResource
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
            'plane_id' => PlaneResource::make($this->whenLoaded('plane')),
            'seat_no' => $this->seat_no,
            'class' => $this->class,
            'price' => $this->price,
        ];
    }
}
