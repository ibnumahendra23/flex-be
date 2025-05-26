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

/**
 * Class Permission
 * 
 * @property string $id
 * @property string $name
 * @property string|null $description
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|CompanyTeam[] $company_teams
 * @property Collection|CompanyUser[] $company_users
 * @property Collection|Role[] $roles
 *
 * @package App\Models
 */
class Permission extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'permissions';
	public $incrementing = false;

	protected $fillable = [
		'name',
		'description'
	];

	public function company_teams()
	{
		return $this->belongsToMany(CompanyTeam::class, 'company_team_permissions')
					->withPivot('id')
					->withTimestamps();
	}

	public function company_users()
	{
		return $this->belongsToMany(CompanyUser::class, 'company_user_permissions')
					->withPivot('id')
					->withTimestamps();
	}

	public function roles()
	{
		return $this->belongsToMany(Role::class, 'role_permissions')
					->withPivot('id')
					->withTimestamps();
	}
}
