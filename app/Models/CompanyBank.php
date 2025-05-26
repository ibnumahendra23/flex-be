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
 * Class CompanyBank
 * 
 * @property string $id
 * @property string $company_id
 * @property string $bank_name
 * @property string $account_number
 * @property string|null $iban
 * @property string|null $bic
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Company $company
 *
 * @package App\Models
 */
class CompanyBank extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'company_banks';
	public $incrementing = false;

	protected $fillable = [
		'company_id',
		'bank_name',
		'account_number',
		'iban',
		'bic'
	];

	public function company()
	{
		return $this->belongsTo(Company::class);
	}
}
