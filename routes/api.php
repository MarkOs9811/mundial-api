<?php

use App\Http\Controllers\Api\PartidoController;
use App\Http\Controllers\Api\PrediccionController;
use App\Http\Controllers\Api\RankingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/predicciones', [PrediccionController::class, 'store'])
    ->middleware('throttle:5,1');
// de prueba
Route::get('/partidos', [PartidoController::class, 'index']);

Route::put('/partidos/{id}/marcador', [PartidoController::class, 'actualizarMarcador']);
Route::get('/ranking', [RankingController::class, 'index']);
