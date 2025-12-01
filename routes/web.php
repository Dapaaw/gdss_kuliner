<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\AlternativeController;
use App\Http\Controllers\Web\AssessmentController;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('/topsis/{userId}', [DashboardController::class, 'topsisDetail'])->name('topsis.detail');

    Route::middleware(['role:admin'])->prefix('alternatives')->name('alternatives.')->group(function () {
        Route::get('/', [AlternativeController::class, 'index'])->name('index');
        Route::get('/create', [AlternativeController::class, 'create'])->name('create');
        Route::post('/', [AlternativeController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AlternativeController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AlternativeController::class, 'update'])->name('update');
        Route::delete('/{id}', [AlternativeController::class, 'destroy'])->name('destroy');
    });

    Route::middleware(['role:dm,admin'])->prefix('assessments')->name('assessments.')->group(function () {
        Route::get('/', [AssessmentController::class, 'index'])->name('index');
        Route::get('/{userId}/list', [AssessmentController::class, 'listResto'])->name('list');
        Route::get('/{userId}/rate/{altId}', [AssessmentController::class, 'edit'])->name('edit');
        Route::put('/{userId}/rate/{altId}', [AssessmentController::class, 'update'])->name('update');
    });

    Route::prefix('alternatives')->name('alternatives.')->group(function () {
        Route::get('/', [AlternativeController::class, 'index'])->name('index');
        Route::get('/create', [AlternativeController::class, 'create'])->name('create');
        Route::post('/', [AlternativeController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AlternativeController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AlternativeController::class, 'update'])->name('update');
        Route::delete('/{id}', [AlternativeController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('assessments')->name('assessments.')->group(function () {
        Route::get('/', [AssessmentController::class, 'index'])->name('index');
        Route::get('/{userId}/list', [AssessmentController::class, 'listResto'])->name('list');
        Route::get('/{userId}/rate/{altId}', [AssessmentController::class, 'edit'])->name('edit');
        Route::put('/{userId}/rate/{altId}', [AssessmentController::class, 'update'])->name('update');
    });

});