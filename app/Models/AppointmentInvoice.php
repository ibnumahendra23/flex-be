<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class AppointmentInvoice extends Model
{
    use HasUuids;

    protected $fillable = [
        'appointment_id',
        'invoice_id'
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function pipelines()
    {
        return $this->morphMany(Pipeline::class, 'moduleable');
    }
}
