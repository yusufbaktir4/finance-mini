<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    ChartOfAccountController, JournalController, InvoiceController, PaymentController, ClosingPeriodController, ReportController
};

Route::apiResource('chart-of-accounts', ChartOfAccountController::class);
Route::apiResource('journals', JournalController::class);
Route::apiResource('invoices', InvoiceController::class);
Route::apiResource('payments', PaymentController::class);
Route::apiResource('closing-periods', ClosingPeriodController::class)->only(['index','store','update','destroy']);

Route::post('invoices/{id}/payments', [InvoiceController::class,'payment']);
Route::get('trial-balance', [ReportController::class,'trialBalance']);
Route::get('trial-balance/export', [ReportController::class,'exportTrialBalance']);
