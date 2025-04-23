<?php

namespace App\DTOs;

use App\Enums\ProjectStatusEnum;

class ProjectDTO
{
    public function __construct(
        public string $name,
        public ?string $description,
        public ProjectStatusEnum $status
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            $data['name'],
            $data['description'] ?? null,
            ProjectStatusEnum::from($data['status'])
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'status' => $this->status->value,
        ];
    }
}
