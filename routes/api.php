<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/gdss/topsis/{userId}', [App\Http\Controllers\GdssController::class, 'checkTopsis']);
Route::get('/gdss/borda', [App\Http\Controllers\GdssController::class, 'checkBorda']);
