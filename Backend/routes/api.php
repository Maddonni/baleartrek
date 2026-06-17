<?php

use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\TrekController;
use App\Http\Controllers\Api\MeetingUserController;
use App\Http\Controllers\Api\CommentController;

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Auth\LoginController;

use App\Models\User;
use App\Models\Trek;


Route::post('/register', [RegisterController::class, 'store']);
Route::post('/login', [LoginController::class, 'store']);

// Protegida pel middleware 'auth:sanctum'
Route::middleware('MULTI-AUTH')->group(function () {

    // Index solo por admin
    Route::middleware('CHECK-ROLEADMIN')->group(function () {
        Route::get('/users', [UserController::class, 'index']);
    });

    // Show / Update / Destroy por email o id
    Route::bind('user', function ($value) {
        return is_numeric($value)
            ? User::findOrFail($value)
            : User::where('email', $value)->firstOrFail();
    });
    Route::get('/user/{user}', [UserController::class, 'show']);
    Route::patch('/user/{user}', [UserController::class, 'update']);
    Route::delete('/user/{user}', [UserController::class, 'destroy']);

    // Api para inscribir y desinscribir usuarios
    Route::post('/meeting/register', [MeetingUserController::class, 'store']);
    Route::delete('/meeting/unregister', [MeetingUserController::class, 'destroy']);

    // Api para crear y eliimnar comentarios
    Route::post('/meeting/newcomment', [CommentController::class, 'store']);
    Route::delete('/comment/delete', [CommentController::class, 'destroy']);

    // Index de treks
    Route::get('/treks', [TrekController::class, 'index']);

    // Show por regNumber o id
    Route::bind('trek', function ($value) {
        return is_numeric($value)
            ? Trek::findOrFail($value)
            : Trek::where('regNumber', $value)->firstOrFail();
    });
    Route::get('/trek/{trek}', [TrekController::class, 'show']);

    // Store de trek
    Route::post('/trek', [TrekController::class, 'store']);

    Route::post('/logout', [LoginController::class, 'destroy']);
});
