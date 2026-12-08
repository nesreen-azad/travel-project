<?php

namespace App\Http\Requests\Ticket;

use App\Enums\Permission;
use App\Models\Airline_meal;
use App\Models\Flight;
use App\Models\Flight_weight;
use App\Models\Passenger;
use App\Models\Plane_seat;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\Attributes\FailOnUnknownFields;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

#[FailOnUnknownFields]
class BookTicketRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->hasPermissions([Permission::MANAGE_FLIGHT_AIRPORT->value]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'pnr' => ['required', 'string', Rule::unique('tickets', 'pnr')],
            'passenger_id' => ['required', 'string',Rule::exists(Passenger::class,'id')],
            'flight_id' => ['required', 'string',Rule::exists(Flight::class,'id')],
            'meal_id' => ['required', 'string',Rule::exists(Airline_meal::class,'id')],
            'seat_number' => ['required', 'string',Rule::exists(Plane_seat::class,'id')],
            'weight_id' => ['required', 'string',Rule::exists(Flight_weight::class,'id')],
            'extra_weight' => ['nullable', 'string'],
            'price' => ['decimal:2'],
            'notes' => ['nullable'],
        ];
    }
}
