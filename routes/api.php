<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MasterDataController;
use App\Http\Controllers\Api\RecommendationController;
use App\Http\Controllers\Api\SchoolController;
use App\Http\Controllers\Api\StudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::post('/register', [AuthController::class , 'register']);
Route::post('/login', [AuthController::class , 'login']);

// Master Data (Public read)
Route::controller(MasterDataController::class)->group(function () {
    Route::get('/levels', 'levels');
    Route::get('/locations', 'locations');
    Route::get('/majors', 'majors');
    Route::get('/facilities', 'facilities');
    Route::get('/accreditations', 'accreditations');
});

// Schools (Public read)
Route::controller(SchoolController::class)->group(function () {
    Route::get('/schools', 'index');
    Route::get('/schools/{id}', 'show');
});

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class , 'logout']);
    Route::get('/user', [AuthController::class , 'user']);

    // Student Profile
    Route::controller(StudentController::class)->group(function () {
            Route::get('/student/profile', 'show');
            Route::put('/student/profile', 'update');
        }
        );

        // Recommendations
        Route::controller(RecommendationController::class)->group(function () {
            Route::get('/recommendations', 'index');
            Route::post('/recommendations', 'store');
            Route::get('/recommendations/{id}', 'show');
        }
        );

        // Favorites
        Route::post('/favorites', [StudentController::class , 'addFavorite']);
        Route::delete('/favorites/{school_id}', [StudentController::class , 'removeFavorite']);
        Route::get('/favorites', [StudentController::class , 'listFavorites']);
    });