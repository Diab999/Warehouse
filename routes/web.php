<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoicePdfController;

Route::get('/', function () {
    return view('welcome');
});

// Invoice PDF route
Route::get('/sales/invoice/{id}/pdf', [InvoicePdfController::class, 'generatePdf'])
    ->name('sales.invoice.pdf')
    ->middleware('auth:sales');
