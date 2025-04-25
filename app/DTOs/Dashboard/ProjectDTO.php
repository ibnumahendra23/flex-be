<?php

namespace App\DTOs\Dashboard;

use App\Enums\ProjectStatusEnum;
use App\Http\Requests\Dashboard\Project\StoreProjectRequest;

class ProjectDTO
{
    public function __construct(
        public string $name,
        public ?string $description,
        public ProjectStatusEnum $status
    ) {}

    public static function fromRequest(StoreProjectRequest $request): self
    {
        return new self(
            name: $request->validated('name'),
            description: $request->validated('description'),
            status: ProjectStatusEnum::from($request->validated('status')),
        );
    }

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
