<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PipelineNote extends Model
{
    use SoftDeletes, HasUuids;
    
	protected $fillable = [
		'pipeline_id',
		'created_by',
		'notes',
	];

	public function pipeline()
	{
		return $this->belongsTo(Pipeline::class);
	}
}
