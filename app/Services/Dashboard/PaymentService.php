<?php

namespace App\Services\Dashboard;

use App\Enums\InvoiceStatusEnum;
use App\Enums\ReviewStatusEnum;
use App\Mail\Lead\LeadReviewSend;
use App\Mail\Subscription\InvoicePaymentFailed;
use App\Mail\Subscription\TrialEndingSoon;
use App\Models\Company;
use App\Models\CompanyMailTemplate;
use App\Models\Invoice;
use App\Models\LeadReview;
use App\Models\Pipeline;
use App\Models\Subscription;
use App\Repositories\Dashboard\Payment\PaymentRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Stripe\Webhook;
use Stripe\Stripe;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

/**
 * Service for handling payment logic for companies, including Stripe webhook events.
 * All payment actions are performed on the company entity (not user).
 *
 * - setupStripeIntent: (commented) Would create a SetupIntent for payment method collection.
 * - addPaymentMethod: (commented) Would attach a payment method to the user (should be company for SAAS).
 * - subscribe: (commented) Would subscribe the user to a plan (should be company for SAAS).
 * - handleWebhook: (commented) Handles Stripe webhook events for payment and trial activation.
 * - handleSetupIntentSucceeded: (commented) Handles trial activation after payment method is added.
 */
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

    /**
     * Handle Stripe webhook events for payment and trial activation (company-based).
     * Handles setup_intent.succeeded and payment_intent.succeeded.
     */
    public function handleWebhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->server('HTTP_STRIPE_SIGNATURE');
        $secret = config('cashier.webhook.secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (\UnexpectedValueException $e) {
            Log::error('Stripe webhook: Invalid payload');
            return response('Invalid payload', 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            Log::error('Stripe webhook: Invalid signature');
            return response('Invalid signature', 400);
        }

        switch ($event->type) {
            case 'setup_intent.succeeded':
                return $this->handleSetupIntentSucceeded($event->data->object);
            case 'payment_intent.succeeded':
                return $this->handlePaymentIntentSucceeded($event->data->object);
            case 'customer.subscription.created':
                return $this->handleSubscriptionCompleted($event);
            case 'customer.subscription.deleted':
                return $this->handleSubscriptionDeleted($event);
            case 'invoice.payment_succeeded':
                return $this->handlePaymentInvoice($event);
            case 'customer.subscription.trial_will_end':
                return $this->handleTrialWillEnd($event);
            case 'invoice.payment_failed':
                return $this->handleInvoicePaymentFailed($event);
            case 'invoice.overdue':
                return $this->handleInvoiceOverdue($event);
            case 'customer.subscription.updated':
                // sinkronkan status (trialing->active/past_due), current_period_end, quantity, dsb.
                return $this->handleSubscriptionUpdated($event);
            default:
                Log::info('Unhandled Stripe event type: ' . $event->type);
                return response('Event type not handled', 200);
        }
    }

    /**
     * Handle setup_intent.succeeded event from Stripe (company-based).
     * Attach payment method to company and activate trial if eligible.
     */
    protected function handleSetupIntentSucceeded($intent)
    {
        $customerId = $intent->customer;
        $paymentMethod = $intent->payment_method;

        $company = \App\Models\Company::where('stripe_id', $customerId)->first();
        if (!$company) {
            Log::error('Stripe webhook: Company not found for customer ' . $customerId);
            return response('Company not found', 404);
        }

        try {
            if (!$company->hasPaymentMethod($paymentMethod)) {
                $company->addPaymentMethod($paymentMethod);
                $company->updateDefaultPaymentMethod($paymentMethod);
            }
            // Aktifkan trial jika belum pernah trial dan belum ada subscription aktif
            if (!$company->subscribed('default') && config('cashier.trial.active')) {
                $packageItem = $company->company_package_items()->where('is_active', true)->first();
                if ($packageItem) {
                    $company->newSubscription('default', $packageItem->stripe_price_id)
                        ->trialDays($packageItem->trial_period)
                        ->create($paymentMethod);
                }
            }
        } catch (\Exception $e) {
            Log::error('Stripe webhook: Error during setup intent handling: ' . $e->getMessage());
            return response('Error during webhook handling', 500);
        }

        return response('Webhook handled', 200);
    }

    /**
     * Handle payment_intent.succeeded event from Stripe (company-based).
     * (Extend as needed for invoice/payment logic)
     */
    protected function handlePaymentIntentSucceeded($intent)
    {
        // You can implement invoice/receipt logic here if needed
        return response('Webhook handled', 200);
    }

    public function handleSubscriptionCompleted($event)
    {
        $subscription = $event->data->object;
        $company = Company::where('stripe_id', $subscription->customer)->first();

        if (!$company) {
            Log::error('Stripe webhook: Company not found for customer ' . $subscription->customer);
            return response('Company not found', 404);
        }

        try {
            // Update subscription status in the database
            $company->subscriptions()->where('stripe_id', $subscription->id)->update([
                'stripe_status' => $subscription->status,
                'ends_at' => $subscription->current_period_end ? Carbon::createFromTimestamp($subscription->current_period_end) : null,
            ]);
        } catch (\Exception $e) {
            Log::error('Stripe webhook: Error handling subscription completed: ' . $e->getMessage());
            return response('Error during webhook handling', 500);
        }

        return response('Webhook handled', 200);
    }

    public function handlePaymentInvoice($payload)
    {
        $invoiceStripeId = $payload->data->object->id;

        $invoice = Invoice::where('stripe_invoice_id', $invoiceStripeId)->first();

        if (!$invoice) {
            Log::error('Stripe webhook: Invoice not found for stripe_invoice_id ' . $invoiceStripeId);
            return response('Invoice not found', 404);
        }

        $invoice->update([
            'status' => InvoiceStatusEnum::PAID->value,
            'paid_at' => now(),
        ]);

        Pipeline::whereIn('moduleable_id', [$invoice->id])->update(['on_deleted_at' => now()->addDays(1)]);

        $review = new LeadReview([
            'lead_id' => $invoice->lead[0]->id,
            'company_id' => $invoice->company_id,
            'status' => ReviewStatusEnum::SENT->value
        ]);

        $review->save();

        $mail = CompanyMailTemplate::where('company_id', $invoice->company_id)->where('type', 'review')->first();
        $linkReview = env('FRONTEND_URL') . '/lead/' . $invoice->lead[0]->id . '/review/' . $review->id;

        Mail::to($invoice->lead[0]->email)->queue(new LeadReviewSend($mail->subject, $mail->content, $linkReview));

        return response('Webhook handled', 200);
    }

    public function handleSubscriptionDeleted($payload)
    {
        $subscription = Subscription::where('stripe_id', $payload->id)->first();
        $subscription->stripe_status = $payload->data->object->status;

        $subscription->save();

        return response('Webhook handled', 200);
    }

    protected function handleTrialWillEnd($event)
    {
        Log::info('Handling trial will end event', $event);
        $subscription = Subscription::where('stripe_id', $event->data->object->id)->first();

        // Notify the user about the upcoming trial end
        $company = Company::find($subscription->company_id)->with('package_items')->first();
        Mail::to($company->email)->queue(new TrialEndingSoon($company));

        return response('Webhook handled', 200);
    }
    protected function handleInvoicePaymentFailed($event)
    {
        // Notify the user about the invoice payment failed
        $company = Company::where('stripe_id', $event->data->object->customer)->first();
        Mail::to($company->email)->queue(new InvoicePaymentFailed($company));

        $subscription = Subscription::where('stripe_id', $event->data->object->id)->first();
        $subscription->stripe_status = $event->data->object->status;
        $subscription->save();

        return response('Webhook handled', 200);
    }

    protected function handleInvoiceOverdue($payload)
    {
        $invoiceStripeId = $payload->data->object->id;

        $invoice = Invoice::where('stripe_invoice_id', $invoiceStripeId)->first();

        $invoice->update([
            'status' => InvoiceStatusEnum::PASS_DUE->value,
        ]);

        Pipeline::where('moduleable_id', $invoice->id)->first()->update([
            'on_delete_at' => now()->addDays(1),
        ]);

        return response('Webhook handled', 200);
    }

    protected function handleSubscriptionUpdated($event)
    {
        $subscription = Subscription::where('stripe_id', $event->data->object->id)->first();
        $subscription->stripe_status = $event->data->object->status;
        $subscription->save();

        return response('Webhook handled', 200);
    }
}
