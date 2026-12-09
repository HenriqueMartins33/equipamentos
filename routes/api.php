<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\EmprestimoController;
use App\Http\Controllers\Api\EquipamentoController;
use App\Http\Controllers\Api\IndisponibilidadeController;
use App\Http\Controllers\Api\ReservaApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('categorias', CategoriaController::class)
        ->only(['index', 'show'])->names('api.categorias');
    Route::apiResource('equipamentos', EquipamentoController::class)
        ->only(['index', 'show'])->names('api.equipamentos');
    Route::apiResource('reservas', ReservaApiController::class)->names('api.reservas');

    Route::middleware('can:manage-categorias')->group(function () {
        Route::apiResource('categorias', CategoriaController::class)
            ->except(['index', 'show'])->names('api.categorias');
    });

    Route::middleware('can:manage-equipamentos')->group(function () {
        Route::apiResource('equipamentos', EquipamentoController::class)
            ->except(['index', 'show'])->names('api.equipamentos');
    });

    Route::middleware('can:manage-emprestimos')->group(function () {
        Route::apiResource('emprestimos', EmprestimoController::class)->names('api.emprestimos');
    });

    Route::middleware('can:manage-indisponibilidades')->group(function () {
        Route::apiResource('indisponibilidades', IndisponibilidadeController::class)->names('api.indisponibilidades');
    });
});