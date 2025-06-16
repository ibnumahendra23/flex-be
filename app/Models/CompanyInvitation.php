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
 * Class CompanyInvitation
 * 
 * @property string $id
 * @property string $invited_by
 * @property string|null $team_id
 * @property string $company_id
 * @property string $email
 * @property string|null $role
 * @property Carbon|null $accepted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Company $company
 * @property User $user
 * @property CompanyTeam|null $company_team
 *
 * @package App\Models
 */
class CompanyInvitation extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'company_invitations';
	public $incrementing = false;

	protected $casts = [
		'accepted_at' => 'datetime'
	];

	protected $fillable = [
		'invited_by',
		'team_id',
		'company_id',
		'email',
		'role',
		'accepted_at',
		'name',
		'status',
		'token',
		'phone'
	];

	public function company()
	{
		return $this->belongsTo(Company::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'invited_by');
	}

	public function company_team()
	{
		return $this->belongsTo(CompanyTeam::class, 'team_id');
	}
}
