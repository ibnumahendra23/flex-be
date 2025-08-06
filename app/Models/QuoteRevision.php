<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class QuoteRevision extends Model
{
	use HasUuids;
    
    protected $fillable = [
        'quote_id',
        'note',
    ];
}
