<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class LeadReview extends Model
{
    use HasUuids;

    protected $fillable = [
        'lead_id',
        'invoice_id',
        'status',
        'stars',
        'review',
        'reviewed_at'
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
