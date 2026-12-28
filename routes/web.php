<?php

use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', PortfolioController::class)->name('home');
Route::post('contact', [ContactMessageController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

// Signed-in users
Route::get('dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

// Portfolio owner only
Route::middleware(['auth', 'owner'])->prefix('manage')->group(function () {
    Route::get('projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::post('projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::put('projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

    Route::get('messages', [ContactMessageController::class, 'index'])->name('messages.index');
    Route::patch('messages/{message}/read', [ContactMessageController::class, 'markAsRead'])->name('messages.read');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
