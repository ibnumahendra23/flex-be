<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class LeadActivity extends Model
{
    use HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'type',
        'lead_id',
        'activityable_id',
        'activityable_type',
    ];

    public function activityable()
    {
        return $this->morphTo();
    }
}
