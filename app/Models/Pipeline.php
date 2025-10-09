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
		'moduleable_type',
		'moduleable_id',
		'pipeline_card_id',
		'warranty',
		'on_deleted_at',
	];

	public function moduleable()
	{
		return $this->morphTo();
	}

	public function lead()
	{
		return $this->belongsTo(Lead::class);
	}

	public function notes()
	{
		return $this->hasMany(PipelineNote::class);
	}

	public function documents()
	{
		return $this->hasMany(PipelineDocument::class);
	}

	public function appointments()
	{
		return $this->hasMany(Appointment::class);
	}
}
