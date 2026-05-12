<?php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

// Rutes públiques (no necessiten token)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Rutes protegides (necessiten token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/tasks',        [TaskController::class, 'index']);
    Route::post('/tasks',       [TaskController::class, 'store']);
    Route::get('/tasks/{id}',   [TaskController::class, 'show']);
    Route::put('/tasks/{id}',   [TaskController::class, 'update']);
    Route::delete('/tasks/{id}',[TaskController::class, 'destroy']);
});