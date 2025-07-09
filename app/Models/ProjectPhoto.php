<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ProjectPhoto extends Model
{
    use HasUuids;

    protected $fillable = [
        'project_id',
        'path',
        'url',
        'name'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
