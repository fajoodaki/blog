<?php

use App\Http\Controllers\Api\User\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Post\PostController;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::middleware('optional.auth')->group(function () {
    Route::prefix('posts')->group(function () {
        Route::get('/', [PostController::class, 'index']);
        Route::post('{post}', [PostController::class, 'show']);
    });
});

Route::middleware('access.jwt')->group(function () {

    Route::prefix('auth')->group(function () {
        Route::get('logout', [AuthController::class, 'logout']);
    });

    Route::group(['prefix' => 'user'], function () {
        Route::get('/me', [UserController::class, 'me']);
    });

    Route::prefix('posts')->group(function () {
        Route::post('/', [PostController::class, 'store']);

        Route::middleware('access.post')->group(function () {
            Route::put('/{post}', [PostController::class, 'update']);
            Route::delete('/{post}', [PostController::class, 'destroy']);
        });
    });
});
