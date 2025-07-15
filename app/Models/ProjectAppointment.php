<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectAppointment extends Model
{
    use HasFactory;
	use HasUuids, SoftDeletes;

    protected $fillable = [
        'project_id',
        'appointment_id'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // public function appointment()
    // {
    //     return $this->belongsTo(CompanyUser::class, 'company_users_id', 'id');
    // }
}
