<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class AppointmentLead extends Model
{
    use HasUuids;

    protected $fillable = [
        'appointment_id',
        'lead_id'
    ];
}
