<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class QuoteLead extends Model
{
	use HasUuids;
	protected $table = 'quote_leads';
	public $incrementing = false;
    
    protected $fillable = [
        'quote_id',
        'lead_id',
    ];

    public function quote()
    {
        return $this->belongsTo(Quote::class);
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }
}
