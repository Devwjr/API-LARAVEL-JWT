<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
});

Route::middleware('auth:api')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });

    Route::apiResource('users', UserController::class)->except(['create', 'edit']);

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/stats', function () {
            return response()->json([
                'total_users' => \App\Models\User::count(),
                'admins' => \App\Models\User::where('role', 'admin')->count(),
                'regular_users' => \App\Models\User::where('role', 'user')->count(),
            ]);
        });
    });
});

Route::get('/public', function () {
    return response()->json([
        'message' => 'API pública acessível sem autenticação',
    ]);
});
