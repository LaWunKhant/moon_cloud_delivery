<?php

use App\Http\Controllers\SecureTransferController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::inertia('/', 'Welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::middleware('auth')->group(function () {
    Route::inertia('/dashboard', 'Dashboard')->name('dashboard');
    Route::get('/transfer', [SecureTransferController::class, 'index'])->name('transfer.index');
    Route::post('/transfer/send', [SecureTransferController::class, 'send'])->name('transfer.send');
});

// Public routes (no auth needed — recipient accesses these)
Route::get('/transfer/{token}', [SecureTransferController::class, 'gate'])->name('transfer.gate');
Route::post('/transfer/{token}/request-code', [SecureTransferController::class, 'requestCode'])->name('transfer.request-code');
Route::post('/transfer/{token}/download', [SecureTransferController::class, 'download'])->name('transfer.download');

require __DIR__.'/settings.php';
