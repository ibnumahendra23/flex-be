<?php

namespace App\Repositories\Dashboard\Payment;

use App\Models\User;
use App\Models\SubscriptionPackage;
use App\Models\SubscriptionPackagePrice;
use Illuminate\Database\Eloquent\Collection;

class PaymentRepository implements PaymentRepositoryInterface
{
    public function allSubscriptionPackages(): Collection
    {
        return SubscriptionPackage::all();
    }

    public function allSubscriptionPackagePrices(): Collection
    {
        return SubscriptionPackagePrice::all();
    }

    public function allSubscriptionPackagePricesByPackage(SubscriptionPackage $subscriptionPackage): Collection
    {
        return SubscriptionPackagePrice::where('subscription_package_id', $subscriptionPackage->id)->get();
    }

    public function getSubscriptionPackage(int $subscriptionPackageId): ?SubscriptionPackage
    {
        return SubscriptionPackage::find($subscriptionPackageId);
    }

    public function getSubscriptionPackagePrice(int $subscriptionPackagePriceId): ?SubscriptionPackagePrice
    {
        return SubscriptionPackagePrice::find($subscriptionPackagePriceId);
    }

    public function getMonthlySubscriptionPackagePrice(): ?SubscriptionPackagePrice
    {
        return SubscriptionPackagePrice::where('interval', 'month')->first();
    }

    public function getYearlySubscriptionPackagePrice(): ?SubscriptionPackagePrice
    {
        return SubscriptionPackagePrice::where('interval', 'year')->first();
    }
}
