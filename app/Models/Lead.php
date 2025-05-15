<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Lead extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $keyType = 'string';

    protected $guarded = ['id'];

    protected static function booted()
    {
        static::deleting(function ($lead) {
            // Soft delete address saat lead di-soft delete
            if (!$lead->isForceDeleting()) {
                $lead->address?->delete();
            }
        });

        static::forceDeleted(function ($lead) {
            // Hard delete address saat lead di-force delete
            $lead->address?->forceDelete();
        });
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
                case 'status':
                    $query->where('status', $value);
                    break;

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
        }

        return $query;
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
            $q->where('name',         'like', "%{$search}%")
                ->orWhere('email',       'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%");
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

    public function address()
    {
        return $this->hasOne(LeadAddress::class, 'lead_id', 'id');
    }

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'company_leads')
            ->using(CompanyLead::class)
            ->withPivot('status')
            ->withTimestamps();
    }
}
