<?php

use Illuminate\Support\Facades\Route;
use Modules\Website\Http\Controllers\ContactController;
use Modules\Website\Http\Controllers\PageController;

Route::name('website.')->group(function () {
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('about', [PageController::class, 'about'])->name('about');
    Route::get('services', [PageController::class, 'services'])->name('services');
    Route::get('projects', [PageController::class, 'projects'])->name('projects');
    Route::get('contact', [ContactController::class, 'show'])->name('contact');
    Route::post('contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
});
