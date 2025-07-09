<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ProjectAddress extends Model
{
    use HasFactory;
	use HasUuids;
    
    protected $fillable = [
        'project_id',
        'street',
        'postal_code',
        'house_number',
        'house_number_addition',
        'city',
        'province'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
