<?php

namespace App\Http\Requests\Auth;

use App\Enums\Language;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends BaseRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // 'name' => ['required', 'string', 'max:255'],
            // 'email' => ['required', 'string', 'email:dns', 'max:255', 'unique:users'],
            // 'phone' => ['nullable', 'string', 'max:255', Rule::unique('users')->whereNotNull('phone')],
            // 'password' => [
            //     'required',
            //     'confirmed',
            //     Password::min(8)
            //         ->letters()
            //         ->mixedCase()
            //         ->numbers()
            //         ->symbols()
            //         ->uncompromised(),
            // ],
            'name' => [
                'required',
                'string',
                'min:3',
                'max:255',
            ],
            'email' => [
                'required',
                'string',
                'email:filter',
                'max:255',
                'lowercase',
                'email:dns',
                Rule::unique('users')->whereNull('deleted_at'),
            ],
            'phone' => [
                'string',
                'max:255',
                Rule::unique('users')->whereNull('deleted_at'),
            ],
            'password' => [
                'required',
                'string',
                Password::defaults(),
            ],
            'language' => [
                'required',
                'string',
                new Enum(Language::class),
            ],
        ];
    }
}
