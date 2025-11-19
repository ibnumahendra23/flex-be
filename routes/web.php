<?php

use App\Models\Agreement;
use App\Models\Invoice;
use App\Models\Quote;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Frontend route from env
    return redirect(config('app.frontend_url', 'https://example.com'));
});

// Mock up email views for testing
Route::get('/welcome-user-email', function () {
    $user = \App\Models\User::first();
    return new \App\Mail\Auth\WelcomeUser($user);
});

require __DIR__ . '/auth.php';

Route::prefix('preview/pdf')->group(function () {
    Route::get('invoices/{invoice}', function (Invoice $invoice) {
        $content = $invoice->load([
            'company.latest_address',
            'lead.address',
            'items.product',
            'address',
        ])->toArray();

        return view('pdf.invoice', ['content' => $content]);
    });

    Route::get('quotations/{quote}', function (Quote $quote) {
        $content = $quote->load([
            'company.latest_address',
            'leads.address',
            'quoteItems.product',
            'quoteAddresses',
        ])->toArray();

        return view('pdf.quotation', ['content' => $content]);
    });

    Route::get('agreements/{agreement}', function (Agreement $agreement) {
        $content = $agreement->load([
            'company.latest_address',
            'lead.address',
            'agreementItems.product',
            'agreementAddress',
            'quote',
            'agremeentExclusions',
            'agremeentPayment.terms',
        ])->toArray();

        return view('pdf.agreement', ['content' => $content]);
    });
});
