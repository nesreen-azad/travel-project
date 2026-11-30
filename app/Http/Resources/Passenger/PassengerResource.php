<?php

namespace App\Http\Resources\Passenger;

use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PassengerResource extends JsonResource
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
        'nationality'=>[ Country::where('id',$this->nationality_id)->first()->name],
        'first_name'=>$this->first_name,
        'last_name'=>$this->last_name,
        'passport_no'=>$this->passport_no,
        'phone'=>$this->phone,
        'email'=>$this->email,
        'birth_date'=>$this->birth_date,
        'passport_expired'=>$this->passport_expired,
        ];
    }
}
