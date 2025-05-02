<?php

namespace App\DTOs\Dashboard\Company;

use App\Http\Requests\Dashboard\Profile\UpdateProfileRequest;

class CompanyDTO
{
    public function __construct(
        public string $name,
    ) {}

    public static function fromRequest(UpdateProfileRequest $request): self
    {
        return new self(
            name: $request->validated('name'),
        );
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['name']
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
        ];
    }
}
