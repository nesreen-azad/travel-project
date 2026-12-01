<?php

namespace App\Http\Requests\Airline;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AirlineMealRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:30'],
            'content' => ['nullable', 'string', 'max:255'],
            'airline_id' => ['required', 'string'],
            'amount' => ['required', 'integer', 'min:0', 'max:255'],
            'price' => ['required', 'decimal:2'],
        ];
    }
}
