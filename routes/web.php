<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\PipelineController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('leads', LeadController::class)->except(['destroy']);
    Route::post('/leads/{lead}/convert', [LeadController::class, 'convert'])->name('leads.convert');

    Route::resource('deals', DealController::class)->except(['destroy']);
    Route::patch('/deals/{deal}/stage', [PipelineController::class, 'update'])->name('deals.stage.update');

    Route::get('/pipeline', [PipelineController::class, 'index'])->name('pipeline.index');

    Route::post('/comments/{type}/{id}', [CommentController::class, 'store'])
        ->whereIn('type', ['lead', 'deal'])
        ->name('comments.store');
});
