<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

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
		'category'
	];

	protected $casts = [
		'send_email_automatic' => 'boolean',
	];
}
