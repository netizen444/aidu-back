<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AchievementController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentGroupController;

//Public routes
Route::post('auth/login', [AuthController::class, 'login']);
Route::post('auth/register', [RegisterController::class, 'register']);

Route::middleware('auth:api')->group(function () {

    // user's authenticated data
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::get('auth/me', [AuthController::class, 'me']);
    Route::post('auth/logout', [AuthController::class, 'logout']);

    // route protected by the middleware
    Route::middleware('role:super_admin')->group(function () {
        Route::apiResource('roles', RoleController::class);
        Route::apiResource('users', UserController::class);
    });

    // Achievements route
    Route::apiResource('achievements', AchievementController::class);

    // StudentGroup routes
    Route::prefix('student-groups')->group(function () {
        Route::get('group/{group_id}', [StudentGroupController::class, 'indexByGroup']);
        Route::get('student/{student_id}', [StudentGroupController::class, 'indexByStudent']);
        Route::post('/', [StudentGroupController::class, 'store']);
        Route::match(['put', 'patch'], '{id}', [StudentGroupController::class, 'updateStatus']);
        Route::delete('{id}', [StudentGroupController::class, 'destroy']);
    });



    // authenticated routes
});
