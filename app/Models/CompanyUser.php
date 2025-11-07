<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;

/**
 * Class CompanyUser
 * 
 * @property string $id
 * @property string $company_id
 * @property string $user_id
 * @property string|null $company_user_role_id
 * @property string|null $status
 * @property bool $is_owner
 * @property bool $is_main
 * @property Carbon|null $joined_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Company $company
 * @property CompanyUserRole|null $company_user_role
 * @property User $user
 * @property Collection|CompanyTeamUser[] $company_team_users
 * @property Collection|Permission[] $permissions
 *
 * @package App\Models
 */
class CompanyUser extends Model
{
	use HasFactory;
	use HasUuids;
	use SoftDeletes;
	protected $table = 'company_users';
	public $incrementing = false;

	protected $casts = [
		'is_owner' => 'bool',
		'is_main' => 'bool',
		'joined_at' => 'datetime'
	];

	protected $fillable = [
		'company_id',
		'user_id',
		'company_user_role_id',
		'status',
		'is_owner',
		'is_main',
		'joined_at',
		'start_time',
		'end_time',
		'day_rate'
	];

	public function company()
	{
		return $this->belongsTo(Company::class);
	}

	public function company_user_role()
	{
		return $this->belongsTo(CompanyUserRole::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function company_team_users()
	{
		return $this->hasMany(CompanyTeamUser::class);
	}

	public function permissions()
	{
		return $this->belongsToMany(Permission::class, 'company_role_permissions')
			->withPivot('id')
			->withTimestamps();
	}

	public function work_days()
	{
		return $this->hasMany(CompanyUserWorkday::class);
	}

	/**
	 * Apply any filters in the form ['status'=>'new', 'category'=>'X', …].
	 */
	public function scopeFilter(Builder $query, array $filters): Builder
	{
		foreach ($filters as $field => $value) {
			if ($value === null || $value === '' || $value === 'all') {
				continue;
			}

			switch ($field) {
				case 'status':
					$query->where('status', $value);
					break;
				default:
					// only apply if the column actually exists
					if (Schema::hasColumn($this->getTable(), $field)) {
						$query->where($field, $value);
					}
			}
		}

		return $query;
	}

	public function scopeSorts(Builder $query, array $sorts): Builder
	{
		foreach ($sorts as $column => $dir) {
			$direction = strtolower($dir) === 'asc' ? 'asc' : 'desc';
			if (Schema::hasColumn($this->getTable(), $column)) {
				$query->orderBy($column, $direction);
			}
		}

		return $query;
	}
}
