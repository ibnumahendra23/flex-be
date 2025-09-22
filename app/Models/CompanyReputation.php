<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyReputation extends Model
{
    use HasFactory;
	use HasUuids;

    protected $fillable = [
        'company_id',
        'auto_sent_review',
        'delay',
        'min_display_rating',
        'mail_template',
        'subject'
    ];
}
