<?php

namespace App\Console\Commands\Subscription;

use App\Models\Package;
use App\Models\PackageItem;
use App\Models\SaasSetting;
use App\Models\Feature;
use App\Models\FeaturePackage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Stripe\Stripe;
use Stripe\Product;
use Stripe\Price;
use Illuminate\Support\Str;
use Stripe\TaxRate;

class InitialPackage extends Command
{
    protected $signature = 'stripe:init-package';
    protected $description = 'Create default Stripe products, prices, and tax for subscriptions';

    public function handle()
    {
        Stripe::setApiKey(config('cashier.secret'));

        $yearlyDiscount = 5.00;

        DB::beginTransaction();

        try {
            // Create features first if they don't exist
            $this->createFeatures();

            $this->createSubscriptionPackage(
                'Basic',
                'Basis subscription for small businesses',
                [
                    'price' => '€29,99/maand',
                    'max_leads' => 'Maximaal 10 leads per maand',
                    'max_offers' => 'Maximaal 5 offertes per maand',
                    'max_invoices' => 'Maximaal 5 facturen per maand',
                    'work_contracts' => 'Geen werkovereenkomsten',
                    'email_templates' => 'Beperkte email templates',
                ],
                29.99,
                $yearlyDiscount,
                'basic',
                ['general', 'lead', 'company']
            );

            $this->createSubscriptionPackage(
                'Pro',
                'Pro subscription for growing businesses',
                [
                    'price' => '€49,99/maand',
                    'max_leads' => 'Maximaal 50 leads per maand',
                    'max_offers' => 'Maximaal 25 offertes per maand',
                    'max_invoices' => 'Maximaal 25 facturen per maand',
                    'work_contracts' => 'Ja, werkovereenkomsten inbegrepen',
                    'email_templates' => 'Onbeperkte email templates',
                ],
                49.99,
                $yearlyDiscount,
                'pro',
                ['general', 'lead', 'company', 'invoice', 'project', 'team']
            );

            $this->createSubscriptionPackage(
                'Enterprise',
                'Enterprise subscription for large businesses',
                [
                    'price' => '€99,99/maand',
                    'max_leads' => 'Maximaal 100 leads per maand',
                    'max_offers' => 'Maximaal 50 offertes per maand',
                    'max_invoices' => 'Maximaal 50 facturen per maand',
                    'work_contracts' => 'Ja, werkovereenkomsten inbegrepen',
                    'email_templates' => 'Onbeperkte email templates',
                ],
                99.99,
                $yearlyDiscount,
                'enterprise',
                ['general', 'lead', 'company', 'invoice', 'project', 'team', 'community', 'support']
            );

            // Create a tax rate for the Netherlands
            $existingSetting = SaasSetting::where('tax_name', 'VAT')->first();
            if (!$existingSetting) {
                $tax = TaxRate::create([
                    'display_name' => 'VAT',
                    'description' => 'Dutch VAT 21%',
                    'jurisdiction' => 'NL',
                    'percentage' => 21.0,
                    'inclusive' => false,
                ]);

                SaasSetting::create([
                    'id' => Str::uuid(),
                    'tax_id' => $tax->id,
                    'tax_name' => $tax->display_name,
                    'tax_description' => $tax->description,
                    'tax_percentage' => $tax->percentage,
                ]);

                $this->info('VAT tax rate created and saved to database.');
            } else {
                $this->warn('VAT tax rate already exists. Skipping...');
            }

            DB::commit();
            $this->info('All subscription products, prices, tax, and feature associations have been created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('An error occurred: ' . $e->getMessage());
        }
    }

    private function createFeatures()
    {
        $features = [
            ['key' => 'dashboard', 'name' => 'Dashboard', 'category' => 'general'],
            ['key' => 'leads', 'name' => 'Lead overview', 'category' => 'lead'],
            ['key' => 'leads_automatic', 'name' => 'Automatic lead integration', 'category' => 'lead'],
            ['key' => 'leads_profile', 'name' => 'Lead profile', 'category' => 'lead'],
            ['key' => 'leads_woz', 'name' => 'WOZ Information', 'category' => 'lead'],
            ['key' => 'pipeline', 'name' => 'Pipeline', 'category' => 'general'],
            ['key' => 'appointments', 'name' => 'Planning', 'category' => 'appointment'],
            ['key' => 'appointment_route', 'name' => 'Route optimization', 'category' => 'appointment'],
            ['key' => 'appointment_worklist', 'name' => 'PDF Worklist', 'category' => 'appointment'],
            ['key' => 'appointment_day_planning', 'name' => 'Day planning', 'category' => 'appointment'],
            ['key' => 'ai_photo', 'name' => 'AI Photo processing', 'category' => 'general'],
            ['key' => 'employees', 'name' => 'Employees', 'category' => 'employees'],
            ['key' => 'products', 'name' => 'Products', 'category' => 'products'],
            ['key' => 'quotes', 'name' => 'Offers', 'category' => 'quote'],
            ['key' => 'invoices', 'name' => 'Invoices', 'category' => 'invoice'],
            ['key' => 'agreements', 'name' => 'Employment agreements', 'category' => 'agreements'],
            ['key' => 'expenses', 'name' => 'Costs', 'category' => 'expense'],
            ['key' => 'projects', 'name' => 'Projects', 'category' => 'project'],
            ['key' => 'project_calculator', 'name' => 'Calculator', 'category' => 'project'],
            ['key' => 'reputation', 'name' => 'Reputation management', 'category' => 'reputation'],
            ['key' => 'request_idea', 'name' => 'Request Idee', 'category' => 'general'],
            ['key' => 'partners', 'name' => 'Partners', 'category' => 'partners'],
            ['key' => 'community', 'name' => 'Community', 'category' => 'community'],
            ['key' => 'support', 'name' => 'Support', 'category' => 'support'],
        ];

        foreach ($features as $feature) {
            Feature::firstOrCreate(
                ['key' => $feature['key']],
                ['name' => $feature['name'], 'category' => $feature['category']]
            );
        }

        $this->info('Features created successfully.');
    }

    private function createSubscriptionPackage($name, $description, $features, $monthlyPrice, $yearlyDiscount, $category, $featureKeys)
    {
        $product = Package::where('name', $name)->first();

        if ($product) {
            $this->warn("Package {$name} already exists. Skipping...");
            return;
        }

        $product = Product::create([
            'name' => $name,
            'description' => $description,
            'metadata' => [
                'type' => 'subscription',
                'category' => $category,
            ],
        ]);

        $package = Package::create([
            'id' => Str::uuid(),
            'stripe_product_id' => $product->id,
            'name' => $product->name,
            'description' => $product->description,
            'features' => json_encode($features),
        ]);

        $monthly = Price::create([
            'unit_amount' => (int) ($monthlyPrice * 100),
            'currency' => 'eur',
            'recurring' => ['interval' => 'month'],
            'product' => $product->id,
        ]);

        PackageItem::create([
            'id' => Str::uuid(),
            'package_id' => $package->id,
            'stripe_price_id' => $monthly->id,
            'stripe_product_id' => $product->id,
            'unit_amount' => $monthly->unit_amount,
            'currency' => $monthly->currency,
            'interval' => $monthly->recurring->interval,
            'trial_period' => 7,
            'discount_amount' => 0,
        ]);

        $yearlyPrice = $monthlyPrice * 12 * ((100 - $yearlyDiscount) / 100);
        $yearly = Price::create([
            'unit_amount' => (int) round($yearlyPrice * 100),
            'currency' => 'eur',
            'recurring' => ['interval' => 'year'],
            'product' => $product->id,
        ]);

        PackageItem::create([
            'id' => Str::uuid(),
            'package_id' => $package->id,
            'stripe_price_id' => $yearly->id,
            'stripe_product_id' => $product->id,
            'unit_amount' => $yearly->unit_amount,
            'currency' => $yearly->currency,
            'interval' => $yearly->recurring->interval,
            'trial_period' => 14,
            'discount_amount' => $yearlyDiscount,
        ]);

        // Associate features with this package
        $this->associateFeatures($package->id, $featureKeys);

        $this->info("$name plan created with associated features.");
    }

    private function associateFeatures($packageId, $featureKeys)
    {
        $features = Feature::whereIn('key', $featureKeys)->get();
        
        foreach ($features as $feature) {
            // Create association
            FeaturePackage::firstOrCreate([
                'feature_id' => $feature->id,
                'package_id' => $packageId,
            ]);
        }
    }
}