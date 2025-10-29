<?php

namespace App\Console\Commands;

use App\Mail\Subscription\UnpaidReminder as SubscriptionUnpaidReminder;
use App\Models\Subscription;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class UnpaidReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:unpaid-reminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        return DB::transaction(function () {
            $subscriptions = Subscription::whereNotIn('stripe_status', ['active', 'trialing', 'cancelled'])->get();

            foreach ($subscriptions as $subscription) {
                Mail::to($subscription->company->email)->queue(
                    new SubscriptionUnpaidReminder($subscription->company, $subscription)
                );
            }
        });
    }
}
