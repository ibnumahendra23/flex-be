<?php

use App\Http\Controllers\Dashboard\AgreementController;
use App\Http\Controllers\Dashboard\InvoiceController;
use App\Http\Controllers\Dashboard\QuoteController;
use Illuminate\Support\Facades\Route;

Route::prefix('portal')->group(function () {
  Route::get('lead/{lead_id}/quote/{quote_id}', [QuoteController::class, 'portalQuote']);
  Route::get('lead/{lead_id}/agreement/{agreement_id}', [AgreementController::class, 'portalAgreement']);
  Route::get('lead/{lead_id}/invoice/{invoice_id}', [InvoiceController::class, 'portalInvoice']);
});