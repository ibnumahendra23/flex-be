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

    public function createCustomerSession(Company $company): array
    {
        if (!$company->hasStripeId()) {
            $company->createOrGetStripeCustomer();
        }

        $stripe = new StripeClient(config('cashier.secret'));

        $session = $stripe->customerSessions->create([
            'customer' => $company->stripe_id,
            // optional: explicitly enable Payment Element component
            'components' => [
                'payment_element' => [
                'enabled' => true,
                'features' => [
                    'payment_method_redisplay' => 'enabled',
                    'payment_method_save' => 'enabled',
                    'payment_method_save_usage' => 'off_session',
                    'payment_method_remove' => 'enabled',
                ],
                ],
            ],
        ]);

        return [
            'customer_session_client_secret' => $session->client_secret,
        ];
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
        // Mengambil subscription yang sudah ada
        $subscription = $company->subscription('default');
        $stripe = new StripeClient(config('cashier.secret'));
        $packageItem = PackageItem::findOrFail($packageItem);

        // Jika subscription belum ada (perusahaan baru), buat subscription default baru
        if (!$subscription) {
            // Buat subscription baru tanpa diskon
            $subscription = $company->newSubscription('default', $packageItem->stripe_price_id)
                ->trialDays($packageItem->trial_period) // Set trial period
                ->create($company->defaultPaymentMethod()->id); // Pastikan sudah ada payment method yang terhubung

            // Update informasi subscription di database lokal
            $company->subscription('default')->update([
                'stripe_price' => $packageItem->stripe_price_id,
                // tambahkan kolom yang sesuai
            ]);

            return $subscription;
        }

        // Jika subscription sudah ada (update subscription)
        // Step 1: Cancel subscription lama di akhir periode
        $stripe->subscriptions->update(
            $subscription->stripe_id,
            [
                'cancel_at_period_end' => true,
            ]
        );

        // Tentukan waktu trial_end, jika ada
        $timeNow = Carbon::now();
        if ($subscription->trial_ends_at && $subscription->trial_ends_at > $timeNow) {
            $timeNow = $subscription->trial_ends_at;
        }

        // Step 2: Tentukan apakah paket ini menggunakan diskon atau tidak
        $subscriptionData = [
            'customer' => $company->stripe_id,
            'items' => [
                ['price' => $packageItem->stripe_price_id],
            ],
            'trial_end' => $timeNow->timestamp,
            'proration_behavior' => 'none',
        ];

        if (Carbon::parse($packageItem->discount_valid_at)->isFuture()) {
            // Jika ada diskon, buatkan coupon dan tambahkan ke subscription baru
            $coupon = $stripe->coupons->create([
                'name' => 'Discount',
                'duration' => 'once',
                'percent_off' => $packageItem['discount_amount'],
            ]);

            $subscriptionData['discounts'] = [
                ['coupon' => $coupon->id]
            ];
        }

        // Buat subscription baru dengan atau tanpa diskon
        $stripe->subscriptions->create($subscriptionData);

        // Update juga di database lokal
        $subscription->stripe_price = $packageItem->stripe_price_id;
        $subscription->save();

        return $subscription;
    }
}
