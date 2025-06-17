<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkDay extends Model
{
    /** @use HasFactory<\Database\Factories\WorkDayFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'name',
    ];
    
}
