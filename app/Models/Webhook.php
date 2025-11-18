<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Webhook extends Model
{
    use HasFactory;
    use HasUuids;

    protected $fillable = [
        'company_id',
        'name',
        'event',
        'is_active',
        'allowed_domains',
        'secret_token',
        'last_triggered_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'allowed_domains' => 'array',
        'is_active' => 'boolean',
        'last_triggered_at' => 'datetime',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function logs()
    {
        return $this->hasMany(WebhookLog::class);
    }
}
