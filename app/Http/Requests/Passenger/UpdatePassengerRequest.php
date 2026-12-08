<?php

namespace App\Http\Requests\Passenger;

use App\Enums\Permission;
use App\Models\Country;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\Attributes\FailOnUnknownFields;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

#[FailOnUnknownFields]
class UpdatePassengerRequest extends FormRequest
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
            'nationality_id' => ['string',Rule::exists(Country::class,'id')],

            'first_name' => ['string', 'min:2', 'max:80'],

            'last_name' => ['string', 'min:2', 'max:150'],

            'passport_no' => ['string', 'max:30', Rule::unique('passengers', 'passport_no')],

            'phone' => ['string', 'min:8', 'max:20'],

            'email' => ['email', 'min:10', 'max:100'],

            'birth_date' => [Rule::date()->format('Y-m-d')],

            'passport_expired' => [Rule::date()->format('Y-m-d')],
        ];
    }
}
