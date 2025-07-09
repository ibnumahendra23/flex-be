<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ProjectNote extends Model
{
    use HasFactory;
	use HasUuids;
    
    protected $fillable = [
        'project_id',
        'created_by',
        'assign_to',
        'notes'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
