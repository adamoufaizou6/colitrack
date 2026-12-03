<?php

use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('tracking'));
Route::get('/suivi/{tracking?}', fn () => view('tracking'))->name('tracking');

Route::middleware('auth')->group(function () {
    Route::get('/admin/invoices/{invoice}/download', [InvoiceController::class, 'download'])
        ->name('invoices.download');
});
