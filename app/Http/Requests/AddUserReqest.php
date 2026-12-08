<?php

namespace App\Http\Requests;

use App\Enums\Permission as EnumsPermission;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AddUserReqest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->hasPermissions([EnumsPermission::MANAGE_USER->value]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:100', Rule::unique(User::class, 'email')],
            'password' => ['required', Password::default(), 'confirmed'],
            'is_active' => ['required', Rule::boolean(true)],
            'permissions' => ['required', 'array', 'min:1'],
            'permissions.*' => ['string', Rule::exists(Permission::class, 'id')],
        ];
    }
}
