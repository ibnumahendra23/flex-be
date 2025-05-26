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
 * Class CompanyLead
 * 
 * @property string $id
 * @property string $company_id
 * @property string $lead_id
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Company $company
 * @property Lead $lead
 *
 * @package App\Models
 */
class CompanyLead extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'company_leads';
	public $incrementing = false;

	protected $fillable = [
		'company_id',
		'lead_id',
		'status'
	];

	public function company()
	{
		return $this->belongsTo(Company::class);
	}

	public function lead()
	{
		return $this->belongsTo(Lead::class);
	}
}
