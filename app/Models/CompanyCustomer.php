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
 * Class CompanyCustomer
 * 
 * @property string $id
 * @property string $company_id
 * @property string $user_id
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Company $company
 * @property User $user
 *
 * @package App\Models
 */
class CompanyCustomer extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'company_customers';
	public $incrementing = false;

	protected $fillable = [
		'company_id',
		'user_id',
		'status'
	];

	public function company()
	{
		return $this->belongsTo(Company::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}
}
