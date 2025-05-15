<?php

namespace App\Services;

use App\Models\Company;
use Stripe\StripeClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PackageItem;
use Laravel\Cashier\PaymentMethod;
use Laravel\Cashier\Subscription;
use Stripe\SetupIntent;

class StripeService
{
    public function updateDefaultPaymentMethod(Company $company, string $setupIntentId): ?PaymentMethod
    {
        $stripe = new StripeClient(config('cashier.secret'));
        $intent = $stripe->setupIntents->retrieve($setupIntentId);
        // $paymentMethod = $intent->payment_method;
        $paymentMethod = $stripe->paymentMethods->retrieve($intent->payment_method);


        $res = $company->addPaymentMethod($paymentMethod);
        $company->updateDefaultPaymentMethod($paymentMethod);

        return $res;
    }

    public function createIntent(Company $company): SetupIntent
    {
        return $company->createSetupIntent();
    }

    public function createTrialSubscription(Company $company, PackageItem $packageItem): Subscription
    {
        return $company->newSubscription('default', $packageItem->stripe_price_id)
            ->trialDays($packageItem->trial_period)
            ->create($company->defaultPaymentMethod()->id);
    }
}
