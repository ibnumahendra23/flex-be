<?php

use App\Models\Agreement;
use App\Models\Invoice;
use App\Models\Quote;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PdfPreviewController;

Route::get('/', function () {
    return redirect(config('app.frontend_url', 'https://example.com'));
});

Route::get('/welcome-user-email', function () {
    $user = \App\Models\User::first();
    return new \App\Mail\Auth\WelcomeUser($user);
});

require __DIR__ . '/auth.php';

// HTML preview (existing) - returns Blade for rapid dev styling comparisons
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

// Inline PDF streaming routes (100% identical to downloaded PDF)
Route::prefix('pdf/preview')->controller(PdfPreviewController::class)->group(function () {
    Route::get('quotation/{quote}', 'quote');
    Route::get('agreement/{agreement}', 'agreement');
    Route::get('invoice/{invoice}', 'invoice');
    Route::post('raw', 'raw'); // body: { type, content }
});
