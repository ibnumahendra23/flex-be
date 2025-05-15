<?php

namespace App\Http\Requests\Dashboard\Profile;


use App\Http\Requests\BaseRequest;
use App\DTOs\Dashboard\Profile\ProfileDTO;

class StoreProfileRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
        ];
    }

    public function toDTO(): ProfileDTO
    {
        return ProfileDTO::fromArray($this->validated());
    }
}
