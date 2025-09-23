<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;

class CalculatorMaterial extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'calculator_id',
        'material',
        'unit',
        'category',
        'type',
        'cogs',
    ];

    public function calculator()
    {
        return $this->belongsTo(Calculator::class);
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
            $q->where('material', 'like', "%{$search}%")
                ->orWhere('unit', 'like', "%{$search}%")
                ->orWhere('category', 'like', "%{$search}%")
                ->orWhere('type', 'like', "%{$search}%")
                ->orWhere('cogs', 'like', "%{$search}%");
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
