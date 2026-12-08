<?php

namespace App\Http\Requests\Plane;

use App\Enums\Permission;
use App\Models\Airline;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\Attributes\FailOnUnknownFields;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

#[FailOnUnknownFields]
class PlaneRequest extends FormRequest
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
            'airline_id'=>['required','string',Rule::exists(Airline::class,'id')],
            'code'=>['required','string','max:10'],
            'plane_type'=>['string','nullable','max:50'],
            'details'=>['string','nullable'],
        ];
    }
}
