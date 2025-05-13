<?php

namespace App\DTOs\Dashboard;

use App\Enums\LeadStatusEnum;
use App\Http\Requests\Dashboard\Lead\StoreLeadRequest;

class LeadDTO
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
        public ?LeadStatusEnum $status,
    ) {}

    public static function fromRequest(StoreLeadRequest $request): self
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
            LeadStatusEnum::from($data['status']),
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'status' => $this->status->value,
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
