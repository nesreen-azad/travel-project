<?php

namespace App\Http\Requests\Plane;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PlaneRequest extends FormRequest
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
            'airline_id'=>['required','string'],
            'code'=>['required','string','max:10'],
            'plane_type'=>['string','nullable','max:50'],
            'details'=>['string','nullable'],
        ];
    }
}
