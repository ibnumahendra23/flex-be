<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CompanyUserRole
 * 
 * @property string $id
 * @property string $company_id
 * @property string $name
 * @property string|null $description
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Company $company
 * @property Collection|CompanyUser[] $company_users
 *
 * @package App\Models
 */
class CompanyUserRole extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'company_user_roles';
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

	public function company_users()
	{
		return $this->hasMany(CompanyUser::class);
	}

	public function permissions()
	{
		return $this->hasMany(CompanyRolePermission::class, 'company_user_role_id', 'id');
	}

	/**
	 * Apply a free-text search across name/email/phone.
	 */
	public function scopeSearch(Builder $query, ?string $search): Builder
	{
		if (strlen(trim($search)) === 0) {
			return $query;
		}

		$search  = str_replace(',', '.', $search);

		return $query->where(function (Builder $q) use ($search) {
			$q->where('name', 'like', "%{$search}%");
		});
	}
}
