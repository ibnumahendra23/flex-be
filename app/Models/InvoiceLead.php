<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class InvoiceLead extends Model
{
    use HasUuids;

    protected $fillable = [
        'invoice_id',
        'lead_id'
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
