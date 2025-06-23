<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class QuoteMember extends Model
{
	use HasUuids;
	protected $table = 'quote_members';
	public $incrementing = false;
    
    protected $fillable = [
        'quote_id',
        'user_id',
    ];
}
