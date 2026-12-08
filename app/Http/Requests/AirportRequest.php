<?php

namespace App\Http\Requests;

use App\Enums\Permission;
use App\Models\City;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\Attributes\FailOnUnknownFields;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

#[FailOnUnknownFields]
class AirportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(Request $request): bool
    {
        return $request->user()->hasPermissions([Permission::MANAGE_FLIGHT_AIRPORT->value]);

    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name_en' => ['required', 'string', 'max:40'],
            'name_ar' => ['required', 'string', 'max:60'],
            'city_id' => ['required', 'string', Rule::exists(City::class, 'id')],
            'lang' => ['required', 'string', 'max:14'],
            'lat' => ['required', 'string', 'max:14'],
        ];
    }
}
