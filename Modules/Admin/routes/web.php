<?php

use Illuminate\Support\Facades\Route;
use Modules\Admin\Http\Controllers\ChangeRequestController;
use Modules\Admin\Http\Controllers\ClientController;
use Modules\Admin\Http\Controllers\DashboardController;
use Modules\Admin\Http\Controllers\InquiryController;
use Modules\Admin\Http\Controllers\InvoiceController;
use Modules\Admin\Http\Controllers\PaymentController;
use Modules\Admin\Http\Controllers\PlanController;
use Modules\Admin\Http\Controllers\ProjectController;
use Modules\Admin\Http\Controllers\ShowcaseController;
use Modules\Admin\Http\Controllers\TeamController;

Route::middleware(['auth', 'role:staff'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('clients', ClientController::class);
    Route::post('clients/{client}/invite', [ClientController::class, 'invite'])->name('clients.invite');
    Route::post('clients/{client}/users', [ClientController::class, 'addUser'])->name('clients.users.store');
    Route::patch('clients/{client}/users/{user}', [ClientController::class, 'toggleUser'])->name('clients.users.toggle');

    Route::resource('projects', ProjectController::class);
    Route::prefix('projects/{project}')->name('projects.')->group(function () {
        Route::post('phases', [PlanController::class, 'storePhase'])->name('phases.store');
        Route::put('phases/{phase}', [PlanController::class, 'updatePhase'])->name('phases.update');
        Route::delete('phases/{phase}', [PlanController::class, 'destroyPhase'])->name('phases.destroy');
        Route::post('phases/{phase}/move/{direction}', [PlanController::class, 'movePhase'])->whereIn('direction', ['up', 'down'])->name('phases.move');
        Route::post('tasks', [PlanController::class, 'storeTask'])->name('tasks.store');
        Route::put('tasks/{task}', [PlanController::class, 'updateTask'])->name('tasks.update');
        Route::patch('tasks/{task}/status', [PlanController::class, 'taskStatus'])->name('tasks.status');
        Route::delete('tasks/{task}', [PlanController::class, 'destroyTask'])->name('tasks.destroy');
        Route::post('updates', [PlanController::class, 'storeUpdate'])->name('updates.store');
    });

    Route::get('requests', [ChangeRequestController::class, 'index'])->name('requests.index');
    Route::put('requests/{changeRequest}', [ChangeRequestController::class, 'respond'])->name('requests.respond');

    Route::resource('invoices', InvoiceController::class);
    Route::post('invoices/{invoice}/send', [InvoiceController::class, 'send'])->name('invoices.send');
    Route::post('invoices/{invoice}/remind', [InvoiceController::class, 'remind'])->name('invoices.remind');
    Route::post('invoices/{invoice}/cancel', [InvoiceController::class, 'cancel'])->name('invoices.cancel');
    Route::post('invoices/{invoice}/payments', [PaymentController::class, 'store'])->name('invoices.payments.store');
    Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::delete('payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');

    Route::get('inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
    Route::get('inquiries/{inquiry}', [InquiryController::class, 'show'])->name('inquiries.show');
    Route::patch('inquiries/{inquiry}', [InquiryController::class, 'update'])->name('inquiries.update');
    Route::delete('inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');

    Route::resource('showcase', ShowcaseController::class)->except('show')->parameters(['showcase' => 'showcase']);

    Route::middleware('role:admin')->group(function () {
        Route::resource('team', TeamController::class)->except('show')->parameters(['team' => 'member']);
    });
});
