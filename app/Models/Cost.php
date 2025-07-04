<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;

class Cost extends Model
{
    use HasUuids, SoftDeletes;
    
    protected $fillable = [
        'company_id',
        'project_id',
        'company',
        'due_date',
        'description',
        'type',
        'amount',
        'percentage',
        'vat_amount',
        'total_amount',
        'notes',
        'voucher'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'percentage' => 'decimal:2',
        'vat_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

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

    /**
     * Apply any filters in the form ['status'=>'new', 'category'=>'X', …].
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        foreach ($filters as $field => $value) {
            if ($value === null || $value === '' || $value === 'all') {
                continue;
            }

            switch ($field) {
                // case 'planned_start_date':
                //     $query->whereDate('planned_start_date', $value);
                //     break;

                // if you later need a date-range filter:
                // case 'start_date':
                // case 'end_date':
                //     // parse & apply date filters here
                //     break;

                default:
                    // only apply if the column actually exists
                    if (Schema::hasColumn($this->getTable(), $field)) {
                        $query->where($field, $value);
                    }
            }
            if (is_array($value) && count($value) === 2 && $value[0] && $value[1]) {
                $query->whereBetween($field, [$value[0], $value[1]]);
            } else {
                // Default: where biasa
                $query->where($field, $value);
            }
        }

        return $query;
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (strlen(trim($search)) === 0) {
            return $query;
        }

        $search  = str_replace(',', '.', $search);

        return $query->where(function (Builder $q) use ($search) {
            $q->where(function ($q) use ($search) {
                $q->where('company', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%")
                  ->orWhere('amount', 'like', "%{$search}%")
                  ->orWhere('total_amount', 'like', "%{$search}%")
                  ->orWhereHas('project', function ($leadQuery) use ($search) {
                      $leadQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('status', 'like', "%{$search}%");
                  });
            });
        });
    }
}
