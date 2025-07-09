<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ProjectDocument extends Model
{
    use HasUuids;

    protected $fillable = [
        'project_id',
        'type',
        'type_id',
        'path',
        'url',
        'name'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
