<?php

// use App\Http\Controllers\Api\RouteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::post('/routes/generate', [RouteController::class, 'generate']);
