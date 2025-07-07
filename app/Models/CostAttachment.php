<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class CostAttachment extends Model
{
    use HasUuids;

    protected $fillable = [
        'cost_id',
        'path',
        'url',
        'name'
    ];
}
