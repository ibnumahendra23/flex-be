<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

class PipelineCard extends Model
{
	use SoftDeletes, HasFactory, HasUuids;

	protected $fillable = [
		'company_id',
		'color',
		'title',
		'description',
		'send_email_automatic',
		'mail_template',
		'category',
		'subject'
	];

	protected $casts = [
		'send_email_automatic' => 'boolean',
	];

	public function scopeFilter(Builder $query, array $filters): Builder
	{
		foreach ($filters as $field => $value) {
			if ($value === null || $value === '' || $value === 'all') {
				continue;
			}
			if (is_array($value) && count($value) === 2 && $value[0] && $value[1]) {
				$query->whereBetween($field, [$value[0], $value[1]]);
			} else {
				// Default: where biasa
				$query->where($field, $value);
			}
		}

		return $query;
	}
}
