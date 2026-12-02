<?php

namespace App\Http\Resources;

use App\Models\Airline;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlaneResource extends JsonResource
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
            'airline' =>$this->airline?->name,
            'code' => $this->code,
            'plane_type' => $this->plane_type,
            'details' => $this->details,
        ];
    }
}
