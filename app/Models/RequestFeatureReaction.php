<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

class RequestFeatureReaction extends Model
{
    use HasUuids;

    protected $fillable = [
        'request_feature_id',
        'user_id',
        'reaction'
    ];

}
