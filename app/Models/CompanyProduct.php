<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;

class CompanyProduct extends Model
{
    use HasUuids, SoftDeletes;

	protected $table = 'company_products';
	public $incrementing = false;
	
    protected $fillable = [
		'company_id',
		'category_id',
		'title',
		'description',
		'unit',
		'price',
		'btw_percentage',
        'color'
	];

    protected $casts = [
        'price' => 'decimal:2',
        'btw_percentage' => 'decimal:2',
    ];

    public function category() : BelongsTo
    {
       return $this->belongsTo(CompanyProductCategory::class);
    }

    public function categories() : HasMany
    {
       return $this->hasMany(CompanyProductCategory::class);
    }

    /**
     * Apply a free-text search across name/email/phone.
     */
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (strlen(trim($search)) === 0) {
            return $query;
        }

        $search  = str_replace(',', '.', $search);

        return $query->where(function (Builder $q) use ($search) {
            $q->where('title', 'like', "%{$search}%");
        });
    }

    /**
     * Apply multiple sort instructions as ['col1'=>'asc','col2'=>'desc']
     */
    public function scopeSorts(Builder $query, array $sorts): Builder
    {
        foreach ($sorts as $column => $dir) {
            $direction = strtolower($dir) === 'asc' ? 'asc' : 'desc';
            if (Schema::hasColumn($this->getTable(), $column)) {
                $query->orderBy($column, $direction);
            }
        }

        return $query;
    }
}
