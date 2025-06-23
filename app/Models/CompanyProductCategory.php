<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class CompanyProductCategory extends Model
{
	use HasUuids;

	protected $table = 'company_product_categories';
	public $incrementing = false;
	
    protected $fillable = [
		'company_id',
		'name',
		'description'
	];

		public function products()
		{
				return $this->hasMany(CompanyProduct::class, 'category_id');
		}
}
