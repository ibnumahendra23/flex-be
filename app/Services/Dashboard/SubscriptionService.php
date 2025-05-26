<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\Subscription\SubscriptionRepositoryInterface;
use Stripe\Collection;
use Stripe\Subscription;

class SubscriptionService
{
    protected $repository;

    public function __construct(SubscriptionRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function index($request): Collection
    {
        return $this->repository->index($request);
    }

    public function show($id): Subscription
    {
        return $this->repository->show($id);
    }
}
