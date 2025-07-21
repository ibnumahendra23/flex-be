<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class AppointmentDate extends Model
{
    use HasUuids;

    protected $fillable = [
        'appointment_id',
        'company_team_id',
        'date',
        'time'
    ];
}
