<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApisPeruController;

// Rutas de tu API (RENIEC / RUC)
Route::get('/apisperu/dni/{dni}', [ApisPeruController::class, 'consultarDNI']);
Route::get('/apisperu/ruc/{ruc}', [ApisPeruController::class, 'consultarRUC']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

