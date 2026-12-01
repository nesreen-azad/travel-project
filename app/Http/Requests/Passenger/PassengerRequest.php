<?php

namespace App\Http\Requests\Passenger;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PassengerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'first_name' => strip_tags(trim($this->first_name)),
            'last_name' => strip_tags(trim($this->last_name)),
        ]
        );
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            'nationality_id' => ['required', 'string'],

            'first_name' => ['min:2', 'max:80', 'required'],

            'last_name' => ['min:2', 'max:150', 'required'],

            'passport_no' => ['required', 'string', 'max:30', Rule::unique('passengers', 'passport_no')],

            'phone' => ['string', 'min:8', 'max:20'],

            'email' => ['email', 'min:10', 'max:100'],

            'birth_date' => ['required', Rule::date()->format('Y-m-d')],

            'passport_expired' => ['required', Rule::date()->format('Y-m-d')],
        ];
    }
}
