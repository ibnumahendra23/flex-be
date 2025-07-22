<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectCost extends Model
{
    use HasFactory;
	use HasUuids, SoftDeletes;

    protected $fillable = [
        'project_id',
        'cost_id'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function cost()
    {
        return $this->belongsTo(Cost::class);
    }
}
