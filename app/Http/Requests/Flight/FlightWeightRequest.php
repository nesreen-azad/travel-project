<?php

namespace App\Http\Requests\Flight;

use App\Enums\Permission;
use App\Models\Flight;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\Attributes\FailOnUnknownFields;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

#[FailOnUnknownFields]
class FlightWeightRequest extends FormRequest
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
            'flight_id' => ['required', 'string',Rule::exists(Flight::class,'id')],
            'handbag' => ['required', 'string', 'max:5'],
            'lagage' => ['required', 'string', 'max:10'],
            'price' => ['required', 'decimal:2'],
        ];
    }
}
