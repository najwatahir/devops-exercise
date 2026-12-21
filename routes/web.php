<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KalkulatorController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/kalkulator', [KalkulatorController::class, 'index']);
Route::post('/kalkulator', [KalkulatorController::class, 'hitung']);

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'app' => config('app.name'),
        'database' => false,
    ]);
});
