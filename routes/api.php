<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductoController;
use App\Http\Controllers\Api\MarcaController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\CategoriaController;

// Si quieres mantener la ruta de prueba que trae Laravel por defecto, puedes dejar esta línea:
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// --- RUTAS DE LA PA3 ---
Route::apiResource('productos', ProductoController::class);
Route::apiResource('marcas', MarcaController::class);

// --- RUTAS DE LA PA4 ---
Route::apiResource('clientes', ClienteController::class);
Route::apiResource('categorias', CategoriaController::class);
