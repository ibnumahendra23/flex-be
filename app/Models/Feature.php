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
 * Class Feature
 * 
 * @property string $id
 * @property string $key
 * @property string $name
 * @property string|null $category
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|Package[] $packages
 *
 * @package App\Models
 */
class Feature extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'features';
	public $incrementing = false;

	protected $fillable = [
		'key',
		'name',
		'category'
	];

	public function packages()
	{
		return $this->belongsToMany(Package::class, 'feature_packages')
					->withPivot('id', 'type')
					->withTimestamps();
	}
}
