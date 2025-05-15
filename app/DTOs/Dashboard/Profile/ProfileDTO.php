<?php

namespace App\DTOs\Dashboard\Profile;

// use App\Enums\ProfileStatusEnum;
use App\Http\Requests\Dashboard\Profile\StoreProfileRequest;

class ProfileDTO
{
    public function __construct(
        public string $name,
        public string $email,
        public string $phone,
        public string $street,
        public string $postal_code,
        public string $house_number,
        public ?string $house_number_addition,
        public string $city,
        public string $province,
        // public ?ProfileStatusEnum $status,
    ) {}

    public static function fromRequest(StoreProfileRequest $request): self
    {
        return self::fromArray($request->validated());
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['name'],
            $data['email'],
            $data['phone'],
            $data['street'],
            $data['postal_code'],
            $data['house_number'],
            $data['house_number_addition'] ?? null,
            $data['city'],
            $data['province'],
            // ProfileStatusEnum::from($data['status']),
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            // 'status' => $this->status->value,
        ];
    }

    public function address(): array
    {
        return [
            'street' => $this->street,
            'postal_code' => $this->postal_code,
            'house_number' => $this->house_number,
            'house_number_addition' => $this->house_number_addition,
            'city' => $this->city,
            'province' => $this->province,
        ];
    }
}
