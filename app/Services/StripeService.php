<?php

namespace App\Services;

use App\Models\User;
use Stripe\StripeClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PackageItem;
use Stripe\SetupIntent;

class StripeService
{
    /**
     * Update the default payment method for a user.
     *
     * @param User $user
     * @param string $setupIntentId
     * @return void
     */
    public function updateDefaultPaymentMethod(User $user, string $setupIntentId): void
    {
        $stripe = new StripeClient(config('cashier.secret'));
        $intent = $stripe->setupIntents->retrieve($setupIntentId);
        $paymentMethod = $intent->payment_method;

        $user->addPaymentMethod($paymentMethod);
        $user->updateDefaultPaymentMethod($paymentMethod);
    }

    public function createIntent(User $user): SetupIntent
    {
        return $user->createSetupIntent();
    }

    public function createTrialSubscription(User $user, PackageItem $packageItem): void
    {
        $user->newSubscription('default', $packageItem->stripe_price_id)
            ->trialDays($packageItem->trial_period)
            ->create($user->defaultPaymentMethod()->id);
    }
}
