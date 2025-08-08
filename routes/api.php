<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CarroApiController;

Route::get('/carros', [CarroApiController::class, 'index']);
Route::post('/carros', [CarroApiController::class, 'store']);
Route::get('/carros/{id}', [CarroApiController::class, 'show']);
Route::put('/carros/{id}', [CarroApiController::class, 'update']);
Route::delete('/carros/{id}', [CarroApiController::class, 'destroy']);

