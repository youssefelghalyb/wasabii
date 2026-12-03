<?php

use Illuminate\Support\Facades\Route;
use Modules\Client\Http\Controllers\ChangeRequestController;
use Modules\Client\Http\Controllers\DashboardController;
use Modules\Client\Http\Controllers\InvoiceController;
use Modules\Client\Http\Controllers\PaymentController;
use Modules\Client\Http\Controllers\ProjectController;

Route::middleware(['auth', 'role:client'])->prefix('portal')->name('client.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('projects/{slug}', [ProjectController::class, 'show'])->name('projects.show');
    Route::post('projects/{slug}/requests', [ChangeRequestController::class, 'store'])->name('projects.requests.store');

    Route::get('requests', [ChangeRequestController::class, 'index'])->name('requests.index');
    Route::get('requests/{id}', [ChangeRequestController::class, 'show'])->name('requests.show');

    Route::get('invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('invoices/{id}', [InvoiceController::class, 'show'])->name('invoices.show');
    Route::get('payments', PaymentController::class)->name('payments.index');
});
