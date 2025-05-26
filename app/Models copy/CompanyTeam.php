<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;


class CompanyTeam extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = ['id'];

    protected $keyType = 'string';

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'company_team_permissions');
    }

    public function company_user()
    {
        return $this->belongsToMany(CompanyUser::class, 'company_team_users');
    }

    public function company_team_user()
    {
        return $this->hasMany(CompanyTeamUser::class, 'company_team_id');
    }
    
}
