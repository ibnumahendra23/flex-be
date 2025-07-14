<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectStaff extends Model
{
    use HasFactory;
	use HasUuids, SoftDeletes;
    protected $table = 'project_staffs';    
    protected $fillable = [
        'project_id',
        'company_users_id',
        'number_of_day',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function employee()
    {
        return $this->belongsTo(CompanyUser::class, 'company_users_id', 'id');
    }
}
