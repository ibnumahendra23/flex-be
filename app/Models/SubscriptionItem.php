<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SubscriptionItem
 * 
 * @property string $id
 * @property string $subscription_id
 * @property string $stripe_id
 * @property string $stripe_product
 * @property string $stripe_price
 * @property int|null $quantity
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Subscription $subscription
 *
 * @package App\Models
 */
class SubscriptionItem extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'subscription_items';
	public $incrementing = false;

	protected $casts = [
		'quantity' => 'int'
	];

	protected $fillable = [
		'subscription_id',
		'stripe_id',
		'stripe_product',
		'stripe_price',
		'quantity'
	];

	public function subscription()
	{
		return $this->belongsTo(Subscription::class);
	}
}
