<?php

namespace App\Models\Dashboard;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\DTOs\Dashboard\ProjectDTO;

class Project extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'name',
        'description',
        'status',
    ];

    public function fillFromDTO(ProjectDTO $dto): self
    {
        $this->fill([
            'name' => $dto->name,
            'description' => $dto->description,
            'status' => $dto->status->value,
        ]);
        return $this;
    }
}
