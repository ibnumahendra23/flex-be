<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class LeadReview extends Model
{
    use HasUuids;

    protected $fillable = [
        'stars',
        'lead_id',
        'review',
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }
}
