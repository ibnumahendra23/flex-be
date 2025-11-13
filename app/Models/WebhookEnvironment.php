<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

class WebhookEnvironment extends Model
{
    use HasUuids;

    protected $fillable = [
        'webhook_id',
        'environment',
        'value',
    ];

    public function webhook()
    {
        return $this->belongsTo(Webhook::class);
    }
}
