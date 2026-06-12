<?php

use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Public verification routes
Route::prefix('verify')->group(function () {
    Route::get('/{token}', [VerificationController::class, 'publicVerify'])->name('verify.public');
    Route::get('/transcript/{token}', [VerificationController::class, 'publicVerify'])->name('verify.transcript');
    Route::get('/student-id/{token}', [VerificationController::class, 'publicVerify'])->name('verify.student-id');
});
