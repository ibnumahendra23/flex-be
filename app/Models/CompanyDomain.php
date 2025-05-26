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
 * Class CompanyDomain
 * 
 * @property string $id
 * @property string $company_id
 * @property string $domain
 * @property string|null $subdomain
 * @property string|null $ssl_certificate
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Company $company
 *
 * @package App\Models
 */
class CompanyDomain extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'company_domains';
	public $incrementing = false;

	protected $fillable = [
		'company_id',
		'domain',
		'subdomain',
		'ssl_certificate'
	];

	public function company()
	{
		return $this->belongsTo(Company::class);
	}
}
