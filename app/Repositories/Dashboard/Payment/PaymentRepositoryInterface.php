<?php

namespace App\Repositories\Dashboard\Payment;

use App\Models\User;
use App\DTOs\Dashboard\Profile\RequestEmailVerificationDTO;
use App\DTOs\Dashboard\Profile\ProfileDTO;
use App\DTOs\Dashboard\Profile\VerifyEmailVerificationDTO;
use Illuminate\Database\Eloquent\Collection;
use App\Models\SubscriptionPackage;
use App\Models\SubscriptionPackagePrice;

interface PaymentRepositoryInterface
{
    public function allSubscriptionPackages(): Collection;
    public function allSubscriptionPackagePrices(): Collection;
    public function allSubscriptionPackagePricesByPackage(SubscriptionPackage $subscriptionPackage): Collection;
    public function getSubscriptionPackage(int $subscriptionPackageId): ?SubscriptionPackage;
    public function getSubscriptionPackagePrice(int $subscriptionPackagePriceId): ?SubscriptionPackagePrice;
    public function getMonthlySubscriptionPackagePrice(): ?SubscriptionPackagePrice;
    public function getYearlySubscriptionPackagePrice(): ?SubscriptionPackagePrice;
}
