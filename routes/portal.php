<?php

use App\Http\Controllers\Dashboard\AgreementController;
use App\Http\Controllers\Dashboard\InvoiceController;
use App\Http\Controllers\Dashboard\PortalAnalyticsController;
use App\Http\Controllers\Dashboard\QuoteController;
use Illuminate\Support\Facades\Route;

Route::prefix('portal')->group(function () {

  // Route::get('lead/{data}', [LeadController::class, 'show']);

  //================================ Quotes =================================\\
  Route::get('lead/{lead_id}/quotes', [QuoteController::class, 'listPortalQuote']);
  Route::get('lead/{lead_id}/quote/{quote_id}', [QuoteController::class, 'portalQuote']);
  Route::get('lead/{lead_id}/quote/{quote_id}/download', [QuoteController::class, 'portalQuoteDownload']);
  Route::post('lead/{lead_id}/quote/{quote_id}/status', [QuoteController::class, 'portalQuoteStatus']); // accepted, rejected
  Route::post('lead/{lead_id}/quote/{quote_id}/revision', [QuoteController::class, 'portalQuoteRevision']);


  //================================ Agreement =================================\\
  Route::get('lead/{lead_id}/agreements', [AgreementController::class, 'listPortalAgreement']);
  Route::get('lead/{lead_id}/agreement/{agreement_id}', [AgreementController::class, 'portalAgreement']);
  Route::get('lead/{lead_id}/agreement/{agreement_id}/download', [AgreementController::class, 'portalAgreementDownload']);
  Route::post('lead/{lead_id}/agreement/{agreement_id}/status', [AgreementController::class, 'portalAgreementStatus']); // accepted, rejected
  Route::post('lead/{lead_id}/agreement/{agreement_id}/revision', [AgreementController::class, 'portalAgreementRevision']);


  //================================ Invoice =================================\\
  Route::get('lead/{lead_id}/invoices', [InvoiceController::class, 'listPortalInvoice']);
  Route::get('lead/{lead_id}/invoice/{invoice_id}', [InvoiceController::class, 'portalInvoice']);
  Route::get('lead/{lead_id}/invoice/{invoice_id}/download', [InvoiceController::class, 'portalInvoiceDownload']);
  Route::post('lead/{lead_id}/invoice/{invoice_id}/status', [InvoiceController::class, 'portalInvoiceStatus']); // accepted, rejected

  Route::put('lead/{lead_id}/review/{review_id}', [InvoiceController::class, 'portalReview']); // accepted, rejected

  //================================ Analytics =================================\\
  Route::get('lead/{lead_id}/analytics', PortalAnalyticsController::class);

  
});
