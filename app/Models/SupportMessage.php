<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SupportMessage extends Model
{
    use HasUuids;

    protected $fillable = [
        'support_id',
        'sender_id',
        'sender_type',
        'message',
    ];

    public function support()
    {
        return $this->belongsTo(Support::class);
    }

    public function sender()
    {
        return $this->morphTo();
    }
}
