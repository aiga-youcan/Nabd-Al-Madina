<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\IncidentController;
use App\Http\Controllers\Api\SignalementController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('/signalements', [SignalementController::class, 'index']);
    Route::post('/signalements', [SignalementController::class, 'store']);
    Route::get('/signalements/{signalement}', [SignalementController::class, 'show']);
    Route::put('/signalements/{signalement}', [SignalementController::class, 'update']);
    Route::delete('/signalements/{signalement}', [SignalementController::class, 'destroy']);
    Route::patch('/signalements/{signalement}/status', [SignalementController::class, 'updateStatus']);
    Route::get('/signalements/{signalement}/similaires', [SignalementController::class, 'similaires']);

    Route::resource('departments', DepartmentController::class)->except(['create', 'edit']);
    Route::resource('incidents', IncidentController::class)->except(['create', 'edit']);
    Route::post('/incidents/validate-grouping', [IncidentController::class, 'validateGrouping']);
});
