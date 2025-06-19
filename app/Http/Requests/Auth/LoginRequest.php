<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\BaseRequest;

/**
 * @OA\Schema(
 *     schema="LoginRequest",
 *     type="object",
 *     required={"email", "password"},
 *     @OA\Property(property="email", type="string", format="email", example="john.doe@example.com"),
 *     @OA\Property(property="password", type="string", example="password123")
 * )
 */
class LoginRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>|\Illuminate\Contracts\Validation\ValidationRule|string>
     */
    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'email:filter',
                'lowercase',
            ],
            'password' => [
                'required',
            ],
            'remember_me' => [
                'required',
                'boolean',
            ],
        ];
    }

    /**
     * Get all of the input and files for the request.
     *
     * @param null|array<int, null|int|string>|mixed $keys
     *
     * @return array<int|string,mixed>
     */
    public function all($keys = null)
    {
        $data = parent::all($keys);

        if (isset($data['email']) && is_string($data['email'])) {
            $data['email'] = strtolower($data['email']);
        }

        if (isset($data['remember_me'])) {
            $data['remember_me'] = filter_var($data['remember_me'], FILTER_VALIDATE_BOOLEAN);
        }

        return $data;
    }
}
