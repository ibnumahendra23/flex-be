<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class LeadAddress
 * 
 * @property string $id
 * @property string $lead_id
 * @property string $street
 * @property string $postal_code
 * @property string $house_number
 * @property string|null $house_number_addition
 * @property string $city
 * @property string|null $province
 * @property string|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Lead $lead
 *
 * @package App\Models
 */
class LeadAddress extends Model
{
	use SoftDeletes;
	use HasFactory;
	use HasUuids;
	protected $table = 'lead_addresses';
	public $incrementing = false;

	protected $fillable = [
		'lead_id',
		'street',
		'postal_code',
		'house_number',
		'house_number_addition',
		'city',
		'province'
	];

	public function lead()
	{
		return $this->belongsTo(Lead::class);
	}
}
