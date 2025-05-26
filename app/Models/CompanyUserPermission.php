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
 * Class CompanyUserPermission
 * 
 * @property string $id
 * @property string $company_user_id
 * @property string $permission_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property CompanyUser $company_user
 * @property Permission $permission
 *
 * @package App\Models
 */
class CompanyUserPermission extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'company_user_permissions';
	public $incrementing = false;

	protected $fillable = [
		'company_user_id',
		'permission_id'
	];

	public function company_user()
	{
		return $this->belongsTo(CompanyUser::class);
	}

	public function permission()
	{
		return $this->belongsTo(Permission::class);
	}
}
