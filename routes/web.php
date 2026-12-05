<?php

use Illuminate\Support\Facades\Route;
use Salesinno\LicenseGuard\Http\Controllers\ActivationController;

$path = trim((string) config('license-guard.activation_path', 'license/activate'), '/');

Route::middleware('web')->prefix($path)->name('license-guard.')->group(function (): void {
    Route::get('/', [ActivationController::class, 'create'])->name('activate');
    Route::post('/', [ActivationController::class, 'store'])->middleware('throttle:10,1')->name('activate.store');
});
