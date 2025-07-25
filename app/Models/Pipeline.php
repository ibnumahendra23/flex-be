<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pipeline extends Model
{
    use SoftDeletes, HasUuids;
    
	protected $fillable = [
		'company_id',
		'lead_id',
		'pipeline_card_id',
		'status',
	];

	public function lead()
	{
		return $this->belongsTo(Lead::class);
	}
}
