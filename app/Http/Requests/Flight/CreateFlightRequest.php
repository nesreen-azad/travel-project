<?php

namespace App\Http\Requests\Flight;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CreateFlightRequest extends FormRequest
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
            'plane_id' => ['required'],
            'from_airport' => ['required'],
            'to_airport' => ['required'],
            'flight_date' => ['required',Rule::dateTime()],
            'duration' => ['required', 'string', 'max:5'],
            'arrivel' => ['required',Rule::dateTime() ],
            'exrta_weight' => ['required', 'decimal:2'],
        ];
    }
}
