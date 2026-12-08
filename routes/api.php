<?php

use App\Http\Controllers\ReservaApiController;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\EquipamentoController;
use Illuminate\Support\Facades\Route;

Route::apiResource('reservas', ReservaApiController::class)->names('api.reservas');

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('categorias', CategoriaController::class)->names('api.categorias');
Route::apiResource('equipamentos', EquipamentoController::class)->names('api.equipamentos');
