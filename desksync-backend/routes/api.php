<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\StandupController;
use App\Http\Controllers\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/**
 * --------------------------------------------------------------------------
 * API Routes - DeskSync Backend
 * --------------------------------------------------------------------------
 * All routes registered here are loaded by the RouteServiceProvider.
 * Secure routes are guarded utilizing Laravel Sanctum and custom middlewares.
 */

/*
|--------------------------------------------------------------------------
| Public & Basic Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Authenticated Core Routes (Protected by Sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function(){
    
    /**
     * Authentication Management
     */
    Route::post('/logout', [AuthController::class, 'logout']);

    /**
     * Task Management API Resource (CRUD Operations)
     */
    Route::apiResource('tasks', TaskController::class);

    /**
     * Employee Daily Standup Logs
     */
    Route::get('/standups', [StandupController::class, 'index']);
    Route::post('/standups', [StandupController::class, 'store']);
    Route::put('/standups/{standup}', [StandupController::class, 'update']);

    /*
    |--------------------------------------------------------------------------
    | Managerial Exclusive Routes (Protected by Role Middleware)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:manager')->prefix('manager')->group(function(){
        /**
         * Administrative monitoring endpoints for overviewing member records,
         * daily standups, and task distribution across the organization.
         */
        Route::get('/members', [ManagerController::class, 'members']);
        Route::get('/standups/today', [ManagerController::class, 'todayStandups']);
        Route::get('/tasks', [ManagerController::class, 'tasks']);
    });
});