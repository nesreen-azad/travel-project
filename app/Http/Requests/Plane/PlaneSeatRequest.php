<?php

namespace App\Http\Requests\Plane;

use App\Enums\PlaneSeatStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PlaneSeatRequest extends FormRequest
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
            'plane_id' => ['required','string'],
            'seat_no' => ['required', 'string','max:20'],
            'class' => ['required',Rule::enum(PlaneSeatStatus::class)],
            'price' => ['required', 'decimal:2'],
        ];
    }
}
