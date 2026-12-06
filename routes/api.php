<?php

use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\EquipamentoController;
use Illuminate\Support\Facades\Route;

Route::apiResource('categorias', CategoriaController::class)->names('api.categorias');
Route::apiResource('equipamentos', EquipamentoController::class)->names('api.equipamentos');