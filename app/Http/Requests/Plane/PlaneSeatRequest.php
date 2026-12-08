<?php

namespace App\Http\Requests\Plane;

//use App\Enums\PlaneSeatStatus;

use App\Enums\Permission;
use App\Models\Plane;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\Attributes\FailOnUnknownFields;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

#[FailOnUnknownFields]
class PlaneSeatRequest extends FormRequest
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
            'plane_id' => ['required','string',Rule::exists(Plane::class,'id')],
            'seat_no' => ['required', 'string','max:20'],
            'class' => ['required','in:first,economy'],//Rule::enum(PlaneSeatStatus::class)->only([PlaneSeatStatus::ECONOMY,PlaneSeatStatus::FIRST])
            'price' => ['required', 'decimal:2'],
        ];
    }
}
