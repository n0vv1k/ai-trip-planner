<?php

use App\Http\Controllers\Api\RouteController;
use Illuminate\Support\Facades\Route;

Route::get('/routes', [RouteController::class, 'index']);
Route::post('/routes/generate', [RouteController::class, 'generate']);
Route::delete('/routes/{id}', [RouteController::class, 'destroy']);