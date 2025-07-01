<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class AgreementAttachment extends Model
{
    use HasUuids;

    protected $fillable = [
        'agreement_id',
        'path',
        'url',
        'name'
    ];
}
