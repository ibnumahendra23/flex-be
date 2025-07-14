<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectPhoto extends Model
{
    use HasUuids, SoftDeletes;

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
