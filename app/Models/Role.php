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
 * Class Role
 * 
 * @property string $id
 * @property string $name
 * @property string|null $description
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|Permission[] $permissions
 * @property Collection|User[] $users
 *
 * @package App\Models
 */
class Role extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'roles';
	public $incrementing = false;

	protected $fillable = [
		'name',
		'description'
	];

	public function permissions()
	{
		return $this->belongsToMany(Permission::class, 'role_permissions')
					->withPivot('id')
					->withTimestamps();
	}

	public function users()
	{
		return $this->hasMany(User::class, 'global_role_id');
	}
}
