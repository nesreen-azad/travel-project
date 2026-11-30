<?php

namespace App\Http\Requests\Flight;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFlightRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'plane_id' => ['string'],
            'from_airport' => ['string'],
            'to_airport' => ['string'],
            'flight_date' => [Rule::dateTime()->format('Y-m-d H:i:s')],
            'duration' => ['string', 'max:5'],
            'arrivel' => [Rule::dateTime()->format('Y-m-d H:i:s')],
            'exrta_weight' => ['decimal:2'],
        ];
    }
}
