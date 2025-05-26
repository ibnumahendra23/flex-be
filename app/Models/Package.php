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
 * Class Package
 * 
 * @property string $id
 * @property string $stripe_product_id
 * @property string $name
 * @property string|null $description
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|Feature[] $features
 * @property Collection|PackageItem[] $package_items
 *
 * @package App\Models
 */
class Package extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'packages';
	public $incrementing = false;

	protected $fillable = [
		'stripe_product_id',
		'name',
		'description'
	];

	public function features()
	{
		return $this->belongsToMany(Feature::class, 'feature_packages')
					->withPivot('id', 'type')
					->withTimestamps();
	}

	public function package_items()
	{
		return $this->hasMany(PackageItem::class);
	}
}
