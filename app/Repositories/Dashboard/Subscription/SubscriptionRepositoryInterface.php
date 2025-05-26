<?php

namespace App\Repositories\Dashboard\Subscription;


use Stripe\Subscription;
use Stripe\Collection;

interface SubscriptionRepositoryInterface
{
    public function index($request): Collection;
    public function show($id): Subscription;
}
