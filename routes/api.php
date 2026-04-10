<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TorneoController;
use App\Http\Controllers\Api\AuthController;
use App\Models\User;

Route::apiResource('tornei', TorneoController::class);

// JOIN torneo
Route::post('/tornei/{id}/join', [TorneoController::class, 'join']);

// AUTH
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// tornei utente
Route::get('/user/{id}/tornei', function ($id) {
    return User::with('tornei')->findOrFail($id)->tornei;
});



