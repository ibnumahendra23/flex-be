<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Company extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = ['id'];

    protected $keyType = 'string';


    // ======================================================================
    // RELATIONS
    // ======================================================================

    public function users()
    {
        return $this->belongsToMany(User::class, 'company_users');
    }

    public function teams()
    {
        return $this->hasMany(CompanyTeam::class);
    }

    public function address()
    {
        return $this->hasOne(CompanyAddress::class);
    }
}
