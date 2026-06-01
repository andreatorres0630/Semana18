<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductoController;
use App\Http\Controllers\Api\VentaController;

Route::get(
    '/productos',
    [ProductoController::class,'index']
);

Route::get(
    '/ventas',
    [VentaController::class,'index']
);

Route::post(
    '/ventas',
    [VentaController::class,'store']
);


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
