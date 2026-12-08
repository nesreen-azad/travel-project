<?php

namespace App\Http\Requests\Airline;

use App\Enums\Permission;
use App\Models\Airline;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\Attributes\FailOnUnknownFields;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

#[FailOnUnknownFields]
class AirlineRequest extends FormRequest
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
            'name_en' => [ 'required','string','max:100',Rule::unique(Airline::class,'name_en')],
            'name_ar' => [ 'required','string','max:100',Rule::unique(Airline::class,'name_ar')],
        ];
    }
}
