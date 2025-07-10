<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ProjectStaff extends Model
{
    use HasFactory;
	use HasUuids;
    protected $table = 'project_staffs';    
    protected $fillable = [
        'project_id',
        'user_id',
        'role',
        'day_rate',
        'number_of_day',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
