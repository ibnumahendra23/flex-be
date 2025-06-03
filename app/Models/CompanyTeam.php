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
 * Class CompanyTeam
 * 
 * @property string $id
 * @property string $company_id
 * @property string $name
 * @property string|null $description
 * @property string $color
 * @property string $status
 * @property string $type
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Company $company
 * @property Collection|CompanyInvitation[] $company_invitations
 * @property Collection|Permission[] $permissions
 * @property Collection|CompanyTeamUser[] $company_team_users
 *
 * @package App\Models
 */
class CompanyTeam extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'company_teams';
	public $incrementing = false;

	protected $fillable = [
		'company_id',
		'name',
		'description',
		'color',
		'status',
		'type'
	];

	public function company()
	{
		return $this->belongsTo(Company::class);
	}

	public function company_invitations()
	{
		return $this->hasMany(CompanyInvitation::class, 'team_id');
	}

	public function permissions()
	{
		return $this->belongsToMany(Permission::class, 'company_team_permissions')
					->withPivot('id')
					->withTimestamps();
	}

	public function company_team_users()
	{
		return $this->hasMany(CompanyTeamUser::class);
	}

	public function appointments()
	{
		return $this->hasMany(Appointment::class, 'team_id');
	}

	public function users()
	{
		return $this->belongsToMany(User::class, 'company_team_users')
					->withPivot('role', 'permissions', 'is_active', 'joined_at')
					->withTimestamps();
	}
}
