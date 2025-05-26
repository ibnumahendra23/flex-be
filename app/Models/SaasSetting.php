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
 * Class SaasSetting
 * 
 * @property string $id
 * @property string $tax_id
 * @property string|null $tax_name
 * @property string|null $tax_description
 * @property string|null $tax_percentage
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class SaasSetting extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'saas_settings';
	public $incrementing = false;

	protected $fillable = [
		'tax_id',
		'tax_name',
		'tax_description',
		'tax_percentage'
	];
}
