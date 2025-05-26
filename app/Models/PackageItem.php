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
 * Class PackageItem
 * 
 * @property string $id
 * @property string $package_id
 * @property string $stripe_price_id
 * @property string $stripe_product_id
 * @property float $unit_amount
 * @property int $trial_period
 * @property string $currency
 * @property string $interval
 * @property float $discount_amount
 * @property Carbon|null $discount_valid_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Package $package
 * @property Collection|Company[] $companies
 *
 * @package App\Models
 */
class PackageItem extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'package_items';
	public $incrementing = false;

	protected $casts = [
		'unit_amount' => 'float',
		'trial_period' => 'int',
		'discount_amount' => 'float',
		'discount_valid_at' => 'datetime'
	];

	protected $fillable = [
		'package_id',
		'stripe_price_id',
		'stripe_product_id',
		'unit_amount',
		'trial_period',
		'currency',
		'interval',
		'discount_amount',
		'discount_valid_at'
	];

	public function package()
	{
		return $this->belongsTo(Package::class);
	}

	public function companies()
	{
		return $this->belongsToMany(Company::class, 'company_package_items')
					->withPivot('id', 'is_active')
					->withTimestamps();
	}
}
