<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\AuthController;


// Authentication
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/send-otp', [AuthController::class, 'sendOtp']);
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

// Public Menu & Catalog
Route::get('/menu', [ProductController::class, 'index']);
Route::get('/menu/search', [ProductController::class, 'search']);
Route::get('/menu/{id}', [ProductController::class, 'show']);

/*
|--------------------------------------------------------------------------
| Protected Routes (Requires Sanctum Token)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    
    // User Profile & Account Management
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::post('/profile/update', [ProfileController::class, 'update']);
    Route::get('/profile/history', [ProfileController::class, 'getHistory']); // Order History
    
    // Favourites
    Route::get('/profile/favourites', [ProfileController::class, 'getFavourites']);
    Route::post('/profile/favourites/toggle', [ProfileController::class, 'toggleFavourite']);

    // Ordering (Handles both 'delivery' and 'takeaway' via payload)
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{id}/track', [OrderController::class, 'trackOrder']);
    
    // Table Reservations
    Route::get('/branches', [ReservationController::class, 'getBranches']);
    Route::post('/reservations/available-tables', [ReservationController::class, 'checkAvailability']);
    Route::post('/reservations', [ReservationController::class, 'store']);
    Route::get('/my-reservations', [ReservationController::class, 'userReservations']);

});