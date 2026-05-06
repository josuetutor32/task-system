<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ReportController;
use App\Http\Controllers\BillingController;

Route::get('/', [ReportController::class, 'index']);

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [ReportController::class, 'index'])->name('dashboard');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/create', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');

    Route::post('/reports/{id}/status', [ReportController::class, 'updateStatus'])->name('reports.status');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/', [ReportController::class, 'index'])->name('home');

    Route::middleware(['admin'])->group(function () {
        Route::post('/reports/{id}/status', [ReportController::class, 'updateStatus']);
    });

    Route::get('/billing', [SubscriptionController::class, 'index']);
    Route::post('/subscribe', [SubscriptionController::class, 'subscribe']);
    Route::get('/billing/plans', [BillingController::class, 'plans']);

});

require __DIR__.'/auth.php';
