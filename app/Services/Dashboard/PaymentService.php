<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\Payment\PaymentRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Stripe\Webhook;
use Stripe\Stripe;
use App\Models\User;

class PaymentService
{
    protected $repository;

    public function __construct(PaymentRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    // public function setupStripeIntent()
    // {
    //     return Auth::user()->createSetupIntent();
    // }

    // public function addPaymentMethod(Request $request)
    // {
    //     $user = Auth::user();
    //     $paymentMethod = $request->input('payment_method');

    //     $user->addPaymentMethod($paymentMethod);

    //     return $user->updateDefaultPaymentMethod($paymentMethod);
    // }

    // public function subscribe(Request $request)
    // {
    //     $user = Auth::user();
    //     $plan = $request->input('plan');

    //     return $user->newSubscription('default', $plan)->create();
    // }

    // public function handleWebhook(Request $request)
    // {
    //     $payload = $request->getContent();
    //     $sigHeader = $request->server('HTTP_STRIPE_SIGNATURE');
    //     $secret = config('cashier.webhook.secret'); // Atur di .env

    //     try {
    //         $event = Webhook::constructEvent($payload, $sigHeader, $secret);
    //     } catch (\UnexpectedValueException $e) {
    //         return response('Invalid payload', 400);
    //     } catch (\Stripe\Exception\SignatureVerificationException $e) {
    //         return response('Invalid signature', 400);
    //     }

    //     switch ($event->type) {
    //         case 'setup_intent.succeeded': // Trigger trial activation here
    //             return $this->handleSetupIntentSucceeded($event->data->object);
    //         case 'payment_intent.succeeded': // Handle successful payment if needed
    //             return $this->handlePaymentIntentSucceeded($event->data->object);
    //         default:
    //             Log::info('Unhandled event type: ' . $event->type);
    //             return response('Event type not handled', 200);
    //     }
    // }


    // protected function handleSetupIntentSucceeded($intent)
    // {
    //     // Ambil customer ID dan payment method dari setup intent
    //     $customerId = $intent->customer;
    //     $paymentMethod = $intent->payment_method;

    //     $user = User::where('stripe_id', $customerId)->first();
    //     if (!$user) {
    //         return response('User not found', 404);
    //     }

    //     try {
    //         // Periksa apakah user sudah memiliki payment method sebelumnya
    //         if (!$user->hasPaymentMethod($paymentMethod)) {
    //             // Jika belum ada, tambahkan payment method baru dan aktifkan trial
    //             $user->addPaymentMethod($paymentMethod);
    //             $user->updateDefaultPaymentMethod($paymentMethod);

    //             // Aktifkan subscription dengan trial hanya jika ini kartu pertama
    //             if (!$user->subscribed('default') && config('cashier.trial.active')) {
    //                 $subscriptionPackage = $this->repository->getMonthlySubscriptionPackagePrice();
    //                 return $user->newSubscription('default', $subscriptionPackage->stripe_price_id)
    //                     ->trialDays(config('cashier.trial.days'))
    //                     ->create($paymentMethod);
    //             }
    //         } else {
    //             // Jika sudah ada payment method, hanya update kartu yang ada tanpa aktifkan trial
    //             $user->updateDefaultPaymentMethod($paymentMethod);
    //         }
    //     } catch (\Exception $e) {
    //         Log::error('Error during setup intent handling: ' . $e->getMessage());
    //         return response('Error during webhook handling', 500);
    //     }

    //     return response('Webhook handled', 200);
    // }

    // protected function handlePaymentIntentSucceeded($intent)
    // {
    //     return response('Webhook handled', 200);
    // }
}
