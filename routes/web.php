<?php
use Illuminate\Support\Facades\Route;

Route::view('/finance/coa', 'finance.chart-of-accounts');
Route::view('/finance/journals', 'finance.journals');
Route::view('/finance/invoices', 'finance.invoices');
Route::view('/finance/payments', 'finance.payments');
Route::view('/finance/trial-balance', 'finance.trial-balance');
