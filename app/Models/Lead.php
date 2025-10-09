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
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

/**
 * Class Lead
 * 
 * @property string $id
 * @property string $name
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|Company[] $companies
 * @property LeadAddress|null $address
 *
 * @package App\Models
 */
class Lead extends Model
{
    use SoftDeletes;
    use HasFactory;
    use HasUuids;
    protected $table = 'leads';
    public $incrementing = false;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'status',
        'source',
        'woz_warde',
        'company_id'
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function address()
    {
        return $this->hasOne(LeadAddress::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function quotes()
    {
        return $this->hasMany(Quote::class);
    }

    public function agreements()
    {
        return $this->hasMany(Agreement::class);
    }
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function notes()
    {
        return $this->hasMany(LeadNote::class);
    }
    public function documents()
    {
        return $this->hasMany(LeadDocument::class);
    }

    public function reviews()
    {
        return $this->hasMany(LeadReview::class);
    }
    public function woz_warde()
    {
        return $this->hasOne(LeadWoz::class);
    }

    public function pipelines()
    {
        return $this->morphMany(Pipeline::class, 'moduleable');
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
                    // Filter status di pivot company_leads (pakai where pada tabel pivot)
                    $query->whereHas('companies', function ($q) use ($value) {
                        $q->where('company_leads.status', $value);
                    });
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
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhereHas('address', function ($qa) use ($search) {
                    $qa->where('street', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhere('province', 'like', "%{$search}%")
                        ->orWhere('postal_code', 'like', "%{$search}%")
                        ->orWhere('house_number', 'like', "%{$search}%")
                        ->orWhere('house_number_addition', 'like', "%{$search}%");
                });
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
