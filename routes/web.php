<?php

use App\Http\Controllers\AttestationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EncadrantController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\StageController;
use App\Http\Controllers\StagiaireController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('stagiaires', StagiaireController::class);
    Route::resource('encadrants', EncadrantController::class);
    Route::resource('stages', StageController::class);
    Route::resource('evaluations', EvaluationController::class)->except(['show']);
    Route::resource('attestations', AttestationController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
});
