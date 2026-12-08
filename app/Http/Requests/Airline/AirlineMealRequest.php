<?php

namespace App\Http\Requests\Airline;

use App\Enums\Permission;
use App\Models\Airline;
use App\Models\Airline_meal;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\Attributes\FailOnUnknownFields;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

#[FailOnUnknownFields]
class AirlineMealRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:30', Rule::unique(Airline_meal::class, 'name')],
            'content' => ['nullable', 'string', 'max:255'],
            'airline_id' => ['required', 'string', Rule::exists(Airline::class, 'id')],
            'amount' => ['required', 'integer', 'min:0', 'max:255'],
            'price' => ['required', 'decimal:2'],
        ];
    }
}
