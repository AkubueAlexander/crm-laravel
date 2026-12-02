<?php

use App\Http\Controllers\Api\Invoices\InvoiceController;
use App\Http\Controllers\Api\Invoices\InvoiceLifecycleController;
use Illuminate\Support\Facades\Route;


Route::get('invoices', [InvoiceController::class, 'index']);

// Creates a draft invoice from an accepted quote: { quote_id, payment_terms_days? }.
Route::post('invoices', [InvoiceController::class, 'store'])->middleware('throttle:30,1');

Route::get('invoices/{invoice}', [InvoiceController::class, 'show'])->whereNumber('invoice');


Route::post('invoices/{invoice}/payments', [\App\Http\Controllers\Api\Invoices\PaymentController::class, 'store'])->whereNumber('invoice')->middleware('throttle:30,1');
Route::post('payments/{payment}/void', [\App\Http\Controllers\Api\Invoices\PaymentController::class, 'void'])->whereNumber('payment')->middleware('throttle:30,1');


Route::post('invoices/{invoice}/transition', [InvoiceLifecycleController::class, 'transition'])->whereNumber('invoice')->middleware('throttle:30,1');
