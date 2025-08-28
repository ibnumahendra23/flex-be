<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comunity extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'user_id',
        'type',
        'role',
        'content',
        'number',
    ];
}
