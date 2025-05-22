<?php

namespace App\Services;

use App\Models\Company;
use Stripe\StripeClient;
use App\Models\PackageItem;
use Laravel\Cashier\PaymentMethod;
use Laravel\Cashier\Subscription;
use Stripe\SetupIntent;
use App\Exceptions\TranslatableException;

class StripeService
{
    public function createIntent(Company $company): SetupIntent
    {
        return $company->createSetupIntent();
    }

    public function updateDefaultPaymentMethod(Company $company, string $setupIntentId): ?PaymentMethod
    {

        if (empty($setupIntentId)) {
            throw new TranslatableException(
                422,
                '',
                'api.ERROR.STRIPE.INVALID_SETUP_INTENT_ID'
            );
        }

        $stripe = new StripeClient(config('cashier.secret'));
        $intent = $stripe->setupIntents->retrieve($setupIntentId);
        $paymentMethod = $stripe->paymentMethods->retrieve($intent->payment_method);

        $res = $company->addPaymentMethod($paymentMethod);
        $company->updateDefaultPaymentMethod($paymentMethod);

        return $res;
    }

    public function createTrialSubscription(Company $company, PackageItem $packageItem): Subscription
    {
        return $company->newSubscription('default', $packageItem->stripe_price_id)
            ->trialDays($packageItem->trial_period)
            ->create($company->defaultPaymentMethod()->id);
    }
}
