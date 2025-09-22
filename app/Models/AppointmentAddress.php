<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class AppointmentAddress extends Model
{
    use HasFactory;
	use HasUuids;
    
    protected $table = 'appointment_addresses';

    protected $fillable = [
        'appointment_id',
        'street',
        'postal_code',
        'house_number',
        'house_number_addition',
        'city',
        'province'
    ];

    public function apointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
