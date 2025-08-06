<?php

use App\Http\Controllers\Dashboard\AgreementController;
use App\Http\Controllers\Dashboard\InvoiceController;
use App\Http\Controllers\Dashboard\QuoteController;
use Illuminate\Support\Facades\Route;

Route::prefix('portal')->group(function () {
  //================================ Quotes =================================\\
  Route::get('lead/{lead_id}/quote/{quote_id}', [QuoteController::class, 'portalQuote']);
  Route::get('lead/{lead_id}/quote/{quote_id}/download', [QuoteController::class, 'portalQuoteDownload']);
  // Route::post('lead/{lead_id}/quote/{quote_id}/accept', [QuoteController::class, 'portalQuoteAccept']);
  // Route::post('lead/{lead_id}/quote/{quote_id}/reject', [QuoteController::class, 'portalQuoteReject']);


  //================================ Agreement =================================\\
  Route::get('lead/{lead_id}/agreement/{agreement_id}', [AgreementController::class, 'portalAgreement']);
  Route::get('lead/{lead_id}/agreement/{agreement_id}/download', [AgreementController::class, 'portalAgreementDownload']);
  // Route::post('lead/{lead_id}/agreement/{agreement_id}/accept', [AgreementController::class, 'portalAgreementAccept']);
  // Route::post('lead/{lead_id}/agreement/{agreement_id}/reject', [AgreementController::class, 'portalAgreementReject']);


  //================================ Invoice =================================\\
  Route::get('lead/{lead_id}/invoice/{invoice_id}', [InvoiceController::class, 'portalInvoice']);
  Route::get('lead/{lead_id}/invoice/{invoice_id}/download', [InvoiceController::class, 'portalInvoiceDownload']);
  // Route::post('lead/{lead_id}/invoice/{invoice_id}/accept', [InvoiceController::class, 'portalInvoiceAccept']);
  // Route::post('lead/{lead_id}/invoice/{invoice_id}/reject', [InvoiceController::class, 'portalInvoiceReject']);
  
});