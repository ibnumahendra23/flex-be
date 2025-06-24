<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyProductCategory extends Model
{
	use HasUuids, SoftDeletes;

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
