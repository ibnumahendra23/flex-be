<?php

namespace App\Services;

use App\Models\Company;
use Stripe\StripeClient;
use App\Models\PackageItem;
use Laravel\Cashier\PaymentMethod;
use Laravel\Cashier\Subscription;
use Stripe\SetupIntent;
use App\Exceptions\TranslatableException;
use Carbon\Carbon;

/**
 * Service for handling Stripe payment and subscription logic for companies.
 * All billing is attached to the Company, not the User.
 *
 * - createIntent: Creates a Stripe SetupIntent for collecting payment method.
 * - updateDefaultPaymentMethod: Attaches and sets a new default payment method for the company.
 * - createTrialSubscription: Starts a subscription with a trial for the company using the selected package item.
 */
class StripeService
{
    /**
     * Create a Stripe SetupIntent for the given company.
     * Used to collect a payment method from the user.
     */
    public function createIntent(Company $company): SetupIntent
    {
        return $company->createSetupIntent();
    }

    /**
     * Attach and set a new default payment method for the company using a Stripe SetupIntent ID.
     * Throws an exception if the setup intent is invalid.
     */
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
        // if ($intent->status !== 'succeeded') {
        //     throw new TranslatableException(
        //         422,
        //         '',
        //         'api.ERROR.STRIPE.SETUP_INTENT_NOT_SUCCEEDED'
        //     );
        // }
        $paymentMethod = $stripe->paymentMethods->retrieve($intent->payment_method);
        $company->updateDefaultPaymentMethod($paymentMethod->id);
        $res = $company->addPaymentMethod($paymentMethod->id);
        return $res;
    }

    /**
     * Create a new subscription for the company with a trial period, using the given package item.
     * The payment method must already be attached to the company.
     */
    public function createTrialSubscription(Company $company, PackageItem $packageItem): Subscription
    {
        return $company->newSubscription('default', $packageItem->stripe_price_id)
            ->trialDays($packageItem->trial_period)
            ->create($company->defaultPaymentMethod()->id);
    }

    public function addPeriodSubscription(Company $company): Subscription
    {
        $subscription = $company->subscription();
        $stripe = new StripeClient(config('cashier.secret'));

        // Ambil tanggal trial akhir sekarang
        $newEndDate = Carbon::parse($subscription->trial_ends_at);

        // Update trial_end di Stripe
        $stripe->subscriptions->update($subscription->stripe_id, [
            'trial_end' => $newEndDate->timestamp,
        ]);

        // Update juga di database lokal (opsional biar sinkron dengan Stripe)
        $subscription->trial_ends_at = $newEndDate;
        $subscription->save();

        return $subscription;
    }

    public function getStatusSubscription(Company $company): Subscription
    {
        $subscription = $company->subscription('default');
        return $subscription->status;
    }

    public function updatePackage(Company $company, string $packageItem): Subscription
    {
        $subscription = $company->subscription('default');
        $stripe = new StripeClient(config('cashier.secret'));
        $packageItem = PackageItem::findOrFail($packageItem);
        // dd($subscription->stripe_id);

        // create subscription baru di Stripe
        // $subscription = $stripe->subscriptions->create([
        //     'customer' => 'cus_Na6dX7aXxi11N4',
        //     'items' => [['price' => 'price_1MowQULkdIwHu7ixraBm864M']],
        // ]);

        //update subscription lama di Stripe
        $subscription = $stripe->subscriptions->update(
            $subscription->stripe_id,
            [
                'items' => [
                    [
                        'id' => $packageItem->stripe_product_id,
                        'price' => $packageItem->stripe_price_id, // Ganti Price ID lama dengan yang baru
                    ],
                ],
                // Opsi umum lainnya yang mungkin Anda perlukan:
                // 'proration_behavior' => 'always_invoice', // Default: 'create_prorations' (membuat tagihan prorata)
                // 'billing_cycle_anchor' => 'now', // Jika ingin segera memulai siklus tagihan baru
            ]
        );

        // Update juga di database lokal (opsional biar sinkron dengan Stripe)
        $subscription->stripe_price = $packageItem->stripe_price_id;
        $subscription->save();

        return $subscription;
    }
}
