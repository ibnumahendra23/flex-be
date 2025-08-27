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
}
