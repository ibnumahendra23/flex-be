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
 * Class FeaturePackage
 * 
 * @property string $id
 * @property string $feature_id
 * @property string $package_id
 * @property string $type
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Feature $feature
 * @property Package $package
 *
 * @package App\Models
 */
class FeaturePackage extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'feature_packages';
	public $incrementing = false;

	protected $fillable = [
		'feature_id',
		'package_id',
		'type'
	];

	public function feature()
	{
		return $this->belongsTo(Feature::class);
	}

	public function package()
	{
		return $this->belongsTo(Package::class);
	}
}
