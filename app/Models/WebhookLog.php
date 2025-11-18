<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class WebhookLog extends Model
{
    use HasFactory;
    use HasUuids;

    protected $fillable = [
        'webhook_id',
        'company_id',
        'event',
        'origin_domain',
        'status',
        'http_code',
        'request_payload',
        'response_body',
        'error_message',
    ];

    protected $casts = [
        'request_payload' => 'array',
    ];

    public function webhook()
    {
        return $this->belongsTo(Webhook::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
