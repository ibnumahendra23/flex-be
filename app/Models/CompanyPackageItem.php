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
 * Class CompanyPackageItem
 * 
 * @property string $id
 * @property string $company_id
 * @property string $package_item_id
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Company $company
 * @property PackageItem $package_item
 *
 * @package App\Models
 */
class CompanyPackageItem extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'company_package_items';
	public $incrementing = false;

	protected $casts = [
		'is_active' => 'bool'
	];

	protected $fillable = [
		'company_id',
		'package_item_id',
		'is_active'
	];

	public function company()
	{
		return $this->belongsTo(Company::class);
	}

	public function package_item()
	{
		return $this->belongsTo(PackageItem::class);
	}
}
