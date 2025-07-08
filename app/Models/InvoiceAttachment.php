<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class InvoiceAttachment extends Model
{
    use HasUuids;

    protected $fillable = [
        'invoice_id',
        'path',
        'url',
        'name'
    ];
}
