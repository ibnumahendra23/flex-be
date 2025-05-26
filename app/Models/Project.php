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
 * Class Project
 * 
 * @property string $id
 * @property string $company_id
 * @property string $name
 * @property string|null $description
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Company $company
 *
 * @package App\Models
 */
class Project extends Model
{
	use SoftDeletes;
	use HasFactory;
	use HasUuids;
	protected $table = 'projects';
	public $incrementing = false;

	protected $fillable = [
		'company_id',
		'name',
		'description',
		'status'
	];

	public function company()
	{
		return $this->belongsTo(Company::class);
	}
}
