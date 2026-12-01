<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AirportRequest extends FormRequest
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
            'location_id' => ['required','string'],
            'name_en' => ['required', 'string', 'max:40'],
            'name_ar' => ['required', 'string', 'max:60'],
            'code' => ['required', 'string', 'max:10'],
            'city_id' => ['required','string'],
        ];
    }
}
