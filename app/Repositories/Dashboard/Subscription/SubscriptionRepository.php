<?php

namespace App\Repositories\Dashboard\Subscription;

use Stripe\Stripe;
use Stripe\Subscription;
use App\Repositories\Dashboard\Subscription\SubscriptionRepositoryInterface;
use Stripe\Collection;

class SubscriptionRepository implements SubscriptionRepositoryInterface
{
    public function __construct()
    {
        Stripe::setApiKey(config('cashier.key'));
    }

    // Get all subscriptions return stripe collection
    public function index($params = []): Collection
    {
        return Subscription::all($params);
    }


    // Get subscription by ID
    public function show($subscriptionId): Subscription
    {
        return Subscription::retrieve($subscriptionId);
    }
}
