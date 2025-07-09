<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ProjectTransport extends Model
{
    use HasFactory;
	use HasUuids;
    
    protected $fillable = [
        'project_id',
        'description',
        'amount',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
