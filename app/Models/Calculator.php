<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

class Calculator extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'company_id',
        'title',
        'description',
        'date',
        'type',
        'complexity',
        'area',
        'profit_margin',
        'vat_amount',
        'total_amount',
    ];

    public function materials()
    {
        return $this->hasMany(CalculatorMaterial::class);
    }

    public function materialRates()
    {
        return $this->hasMany(CalculatorMaterialRate::class);
    }

    public function others()
    {
        return $this->hasMany(CalculatorOther::class);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        foreach ($filters as $field => $value) {
            if ($value === null || $value === '' || $value === 'all') {
                continue;
            }

            if (Schema::hasColumn($this->getTable(), $field)) {
                $query->where($field, $value);
            }
        }

        return $query;
    }

    /**
     * Apply a free-text search across name/email/phone.
     */
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        $search  = str_replace(',', '.', $search);

        $query->where(function (Builder $q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('date', 'like', "%{$search}%")
                ->orWhere('area', 'like', "%{$search}%")
                ->orWhere('type', 'like', "%{$search}%")
                ->orWhere('total_amount', 'like', "%{$search}%");
        });

        return $query;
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
