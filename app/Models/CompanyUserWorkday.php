<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyUserWorkday extends Model
{
    protected $table = 'company_user_work_days';

    protected $fillable = [
        'id',
        'company_user_id',
        'work_day_id',
    ];


    public function companyUser()
    {
        return $this->belongsTo(CompanyUser::class, 'company_user_id', 'id');
    }
}
