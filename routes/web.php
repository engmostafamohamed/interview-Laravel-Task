<?php

use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/transactions');

Route::get('/transactions', [ReportController::class, 'transactions'])->name('transactions.index');
Route::get('/transactions/{transactionReport}/items', [ReportController::class, 'transactionItems'])->name('transactions.items');
Route::get('/invoice-items', [ReportController::class, 'invoiceItems'])->name('invoice-items.index');
Route::get('/distributors', [ReportController::class, 'distributors'])->name('distributors.index');
