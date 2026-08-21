<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TodoController;
use App\Http\Controllers\Api\AuthController;

// API Base Route
Route::get('/', function () {
    return response()->json([
        'success' => true,
        'message' => 'API is working!'
    ]);
});

// Register
Route::post('/register', [AuthController::class, 'register']);

// Login
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware(['auth:sanctum'])->group(function () {

    // Get authenticated user
    Route::get('/user', function (Request $request) {
        return response()->json([
            'success' => true,
            'data' => $request->user()
        ]);
    });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Get Todos
    Route::get('/todos', [TodoController::class, 'index']);
});

// Test API
Route::get('/hello', function () {
    return response()->json([
        'success' => true,
        'message' => 'Hello, API is working!'
    ]);
});