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
 * Class CompanyAddress
 * 
 * @property string $id
 * @property string $company_id
 * @property string $street
 * @property string $postal_code
 * @property string $house_number
 * @property string|null $house_number_addition
 * @property string $city
 * @property string|null $province
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Company $company
 *
 * @package App\Models
 */
class CompanyAddress extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'company_addresses';
	public $incrementing = false;

	protected $fillable = [
		'company_id',
		'street',
		'postal_code',
		'house_number',
		'house_number_addition',
		'city',
		'province'
	];

	public function company()
	{
		return $this->belongsTo(Company::class);
	}
}
