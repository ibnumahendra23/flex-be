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
 * Class CompanyPosition
 * 
 * @property string $id
 * @property string $company_id
 * @property string $name
 * @property string|null $description
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Company $company
 *
 * @package App\Models
 */
class CompanyPosition extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'company_positions';
	public $incrementing = false;

	protected $fillable = [
		'company_id',
		'name',
		'description'
	];

	public function company()
	{
		return $this->belongsTo(Company::class);
	}
}
