<?php

namespace App\Http\Requests\Flight;

use App\Enums\Permission;
use App\Models\Airport;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\Attributes\FailOnUnknownFields;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

#[FailOnUnknownFields]
class SearchFlightRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->hasPermissions([Permission::MANAGE_FLIGHT_AIRPORT->value])
                || $this->user()->hasPermissions([Permission::VIEW_FLIGHT->value]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'from_airport' => ['required', ' string',Rule::exists(Airport::class,'id')],
            'to_airport' => ['required', 'string',Rule::exists(Airport::class,'id')],
            'from_date' => ['required', Rule::dateTime()],
            'to_date'=>['required',Rule::dateTime()],
        ];
    }
}
