<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class WipeMigrate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'system:wipe-migrate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Wipe all data and migrate the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Before running this command, make sure to delete test data from stripe first. You can do this by logging in to Stripe and deleting the test data manually.');
        $this->info('Delete test data from Stripe: https://dashboard.stripe.com/test/data/overview');

        // Prompt for confirmation
        $confirm = $this->confirm('Are you sure you want to wipe all data and migrate the database? This action cannot be undone.', false);
        if (!$confirm) {
            $this->info('Command cancelled.');
            return;
        }

        $this->info('Initiating...');

        $this->info('Processing database wipe and migration');
        $this->call('migrate:fresh', ['--seed' => true]);
        $this->info('Database migrated and seeded.');

        $this->info('Creating default Stripe products and prices...');
        $this->call('stripe:init-package');
        $this->info('Default Stripe products and prices created.');

        $this->info('Optimizing application...');
        $this->call('optimize:clear');
        $this->info('Application optimized.');

        $this->info('All done!');
    }
}
