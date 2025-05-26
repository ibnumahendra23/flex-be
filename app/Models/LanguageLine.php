<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class LanguageLine
 * 
 * @property string $id
 * @property string $group
 * @property string $key
 * @property array $text
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class LanguageLine extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'language_lines';
	public $incrementing = false;

	protected $casts = [
		'text' => 'json'
	];

	protected $fillable = [
		'group',
		'key',
		'text'
	];
}
