<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class CompanyQuotationAttachment extends Model
{
    use HasUuids;
    
    protected $fillable = [
        'company_id',
        'name',
        'url',
        'path',
    ];
}
