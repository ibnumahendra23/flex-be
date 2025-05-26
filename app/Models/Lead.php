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
 * @property Collection|LeadAddress[] $lead_addresses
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
		'email'
	];

	public function companies()
	{
		return $this->belongsToMany(Company::class, 'company_leads')
					->withPivot('id', 'status')
					->withTimestamps();
	}

	public function lead_addresses()
	{
		return $this->hasMany(LeadAddress::class);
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

}
