<?php

use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\EquipamentoController;
use App\Http\Controllers\Api\ReservaApiController;
use App\Http\Controllers\Api\IndisponibilidadeController;
use App\Http\Controllers\Api\EmprestimoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('categorias', CategoriaController::class)->names('api.categorias');
Route::apiResource('equipamentos', EquipamentoController::class)->names('api.equipamentos');
Route::apiResource('reservas', ReservaApiController::class)->names('api.reservas');
Route::apiResource('emprestimos', EmprestimoController::class)->names('api.emprestimos');
Route::apiResource('indisponibilidades', IndisponibilidadeController::class)->names('api.indisponibilidades');
