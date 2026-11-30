<?php

namespace App\Http\Requests\Ticket;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookTicketRequest extends FormRequest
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
            'pnr' => ['required', 'string', Rule::unique('tickets', 'pnr')],
            'passenger_id' => ['required', 'string'],
            'flight_id' => ['required', 'string'],
            'meal_id' => ['required', 'string'],
            'seat_number' => ['required', 'string'],
            'weight_id' => ['required', 'string'],
            'extra_weight' => ['nullable', 'string'],
            'price' => ['decimal:2'],
            'note' => ['nullable'],
        ];
    }
}
