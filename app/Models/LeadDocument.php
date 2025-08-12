<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeadDocument extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'lead_id',
        'category',
        'title',
        'path',
        'url',
        'name'
    ];

}
