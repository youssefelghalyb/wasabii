<?php

use Illuminate\Support\Facades\Route;
use Modules\Outreach\Http\Controllers\AiSettingsController;
use Modules\Outreach\Http\Controllers\CampaignController;
use Modules\Outreach\Http\Controllers\CompanyController;
use Modules\Outreach\Http\Controllers\DashboardController;
use Modules\Outreach\Http\Controllers\EmailController;
use Modules\Outreach\Http\Controllers\ImportController;
use Modules\Outreach\Http\Controllers\LandingPageController;
use Modules\Outreach\Http\Controllers\PreviewController;

// Public, token-based, rate limited, no authentication.
Route::get('preview/{token}', PreviewController::class)->middleware('throttle:outreach-preview')->name('outreach.preview');

Route::middleware(['auth', 'role:staff'])->prefix('admin/outreach')->name('admin.outreach.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('campaigns', [CampaignController::class, 'index'])->name('campaigns.index');
    Route::get('campaigns/create', [CampaignController::class, 'create'])->name('campaigns.create');
    Route::post('campaigns', [CampaignController::class, 'store'])->name('campaigns.store');
    Route::get('campaigns/{campaign}', [CampaignController::class, 'show'])->name('campaigns.show');
    Route::delete('campaigns/{campaign}', [CampaignController::class, 'destroy'])->name('campaigns.destroy');
    Route::post('campaigns/{campaign}/{action}', [CampaignController::class, 'action'])
        ->whereIn('action', ['start', 'pause', 'resume', 'cancel', 'retry', 'send-approved', 'approve-all'])->name('campaigns.action');

    Route::get('import', [ImportController::class, 'create'])->name('imports.create');
    Route::get('import/sample', [ImportController::class, 'sample'])->name('imports.sample');
    Route::post('import', [ImportController::class, 'store'])->name('imports.store');
    Route::get('import/{import}', [ImportController::class, 'show'])->name('imports.show');
    Route::post('import/{import}/confirm', [ImportController::class, 'confirm'])->name('imports.confirm');
    Route::delete('import/{import}', [ImportController::class, 'destroy'])->name('imports.destroy');

    Route::get('companies', [CompanyController::class, 'index'])->name('companies.index');
    Route::get('companies/{company}', [CompanyController::class, 'show'])->name('companies.show');
    Route::post('companies/{company}/retry', [CompanyController::class, 'retry'])->name('companies.retry');
    Route::post('companies/{company}/research', [CompanyController::class, 'research'])->name('companies.research');
    Route::delete('companies/{company}', [CompanyController::class, 'destroy'])->name('companies.destroy');

    Route::prefix('companies/{company}')->group(function () {
        Route::get('page', [LandingPageController::class, 'show'])->name('pages.show');
        Route::get('page/render', [LandingPageController::class, 'render'])->name('pages.render');
        Route::get('compare', [LandingPageController::class, 'compare'])->name('pages.compare');
        Route::put('page', [LandingPageController::class, 'update'])->name('pages.update');
        Route::post('page/generate', [LandingPageController::class, 'generate'])->name('pages.generate');
        Route::post('page/section', [LandingPageController::class, 'section'])->name('pages.section');
        Route::post('page/approve', [LandingPageController::class, 'approve'])->name('pages.approve');
        Route::post('page/link/{op}', [LandingPageController::class, 'link'])->whereIn('op', ['issue', 'revoke', 'extend'])->name('pages.link');

        Route::get('email', [EmailController::class, 'show'])->name('emails.show');
        Route::put('email', [EmailController::class, 'update'])->name('emails.update');
        Route::post('email/generate', [EmailController::class, 'generate'])->name('emails.generate');
        Route::post('email/{op}', [EmailController::class, 'decide'])->whereIn('op', ['approve', 'reject', 'send'])->name('emails.decide');
    });

    Route::get('ai', [AiSettingsController::class, 'show'])->name('ai.show');
    Route::put('ai', [AiSettingsController::class, 'update'])->middleware('role:admin')->name('ai.update');
    Route::post('ai/test', [AiSettingsController::class, 'test'])->middleware('role:admin')->name('ai.test');
});
