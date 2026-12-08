<?php

namespace App\Http\Requests\Flight;

use App\Enums\Permission;
use App\Models\Airport;
use App\Models\Plane;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\Attributes\FailOnUnknownFields;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

#[FailOnUnknownFields]
class UpdateFlightRequest extends FormRequest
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
            'plane_id' => ['string',Rule::exists(Plane::class,'id')],
            'from_airport' => ['string',Rule::exists(Airport::class,'id')],
            'to_airport' => ['string',Rule::exists(Airport::class,'id')],
            'flight_date' => [Rule::dateTime()->format('Y-m-d H:i:s')],
            'duration' => ['string', 'max:5'],
            'arrivel' => [Rule::dateTime()->format('Y-m-d H:i:s')],
            'exrta_weight' => ['decimal:2'],
        ];
    }
}
