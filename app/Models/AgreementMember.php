<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class AgreementMember extends Model
{
    use HasUuids;

    protected $fillable = [
        'agreement_id',
        'user_id'
    ];
}
