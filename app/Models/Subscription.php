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
use Laravel\Cashier\Subscription as CashierSubscription;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;


/**
 * Class Subscription
 * 
 * @property string $id
 * @property string $company_id
 * @property string $type
 * @property string $stripe_id
 * @property string $stripe_status
 * @property string|null $stripe_price
 * @property int|null $quantity
 * @property Carbon|null $trial_ends_at
 * @property Carbon|null $ends_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Company $company
 * @property Collection|SubscriptionItem[] $subscription_items
 *
 * @package App\Models
 */
class Subscription extends CashierSubscription
{
	use HasFactory;
	use HasUuids;
	protected $table = 'subscriptions';
	public $incrementing = false;

	protected $casts = [
		'quantity' => 'int',
		'trial_ends_at' => 'datetime',
		'ends_at' => 'datetime'
	];

	protected $fillable = [
		'company_id',
		'type',
		'stripe_id',
		'stripe_status',
		'stripe_price',
		'quantity',
		'trial_ends_at',
		'ends_at',
		'free_period'
	];

	public function company()
	{
		return $this->belongsTo(Company::class);
	}

	public function items()
	{
		return $this->hasMany(SubscriptionItem::class);
	}

	public function packages()
	{
		return $this->belongsTo(PackageItem::class, 'stripe_price', 'stripe_price_id');
	}

	public function scopeSearch(Builder $query, ?string $search): Builder
    {
			$search  = str_replace(',', '.', $search);

			// Kalau ada search
			$search = str_replace(',', '.', $search);

			$query->where(function (Builder $q) use ($search) {
					$q->where('stripe_price', 'like', "%{$search}%")
					->orWhere('stripe_status', 'like', "%{$search}%")
					->orWhereHas('company', function (Builder $leadQuery) use ($search) {
							$leadQuery->where('name', 'like', "%{$search}%")
													->orWhere('email', 'like', "%{$search}%");
					});
			});

			return $query;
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

						// only apply if the column actually exists
						if (Schema::hasColumn($this->getTable(), $field)) {
								$query->where($field, $value);
						}
        }

        return $query;
    }
}
