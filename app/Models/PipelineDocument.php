<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PipelineDocument extends Model
{
    use SoftDeletes, HasUuids;
    
	protected $fillable = [
		'pipeline_id',
		'type', // 'quote', 'agreement', 'invoice'
		'type_id',
		'name',
		'url',
		'path',
	];

	public function pipeline()
	{
		return $this->belongsTo(Pipeline::class);
	}

	public function quote()
	{
		return $this->belongsTo(Quote::class, 'type_id');
	}

	public function agreement()
	{
		return $this->belongsTo(Agreement::class, 'type_id');
	}

	public function invoice()
	{
		return $this->belongsTo(Invoice::class, 'type_id');
	}
}
