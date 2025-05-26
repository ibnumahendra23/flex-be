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
 * Class CompanyTeamPermission
 * 
 * @property string $id
 * @property string $company_team_id
 * @property string $permission_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property CompanyTeam $company_team
 * @property Permission $permission
 *
 * @package App\Models
 */
class CompanyTeamPermission extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'company_team_permissions';
	public $incrementing = false;

	protected $fillable = [
		'company_team_id',
		'permission_id'
	];

	public function company_team()
	{
		return $this->belongsTo(CompanyTeam::class);
	}

	public function permission()
	{
		return $this->belongsTo(Permission::class);
	}
}
