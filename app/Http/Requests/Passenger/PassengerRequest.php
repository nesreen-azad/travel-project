<?php

namespace App\Http\Requests\Passenger;

use App\Enums\Permission;
use App\Models\Country;
use Illuminate\Foundation\Http\Attributes\FailOnUnknownFields;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

#[FailOnUnknownFields]
class PassengerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->hasPermissions([Permission::MANAGE_PASSENGER_TICKET->value]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            'nationality_id' => ['required', 'string',Rule::exists(Country::class,'id')],

            'first_name' => [ 'required','min:2', 'max:80'],

            'last_name' => [ 'required','min:2', 'max:150'],

            'passport_no' => ['required', 'string', 'max:30', Rule::unique('passengers', 'passport_no')],

            'phone' => ['string', 'min:8', 'max:20'],

            'email' => ['email', 'min:10', 'max:100'],

            'birth_date' => ['required', Rule::date()->format('Y-m-d')],

            'passport_expired' => ['required', Rule::date()->format('Y-m-d')],
        ];
    }
}
