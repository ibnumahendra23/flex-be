<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class CompanyTeamUser
 * 
 * @property string $id
 * @property string $company_team_id
 * @property string $company_user_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property CompanyTeam $company_team
 * @property CompanyUser $company_user
 *
 * @package App\Models
 */
class CompanyTeamUser extends Model
{
	use HasFactory;
	use HasUuids;
	use SoftDeletes;
	protected $table = 'company_team_users';
	public $incrementing = false;

	protected $fillable = [
		'company_team_id',
		'company_user_id'
	];

	public function company_team()
	{
		return $this->belongsTo(CompanyTeam::class);
	}

	public function company_user()
	{
		return $this->belongsTo(CompanyUser::class);
	}
}
