<?php

use App\Http\Controllers\Api\Auth\ForgotPasswordController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Profile\ProfileController;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
 */

Route::get( 'test', function () {
    return response()->json( [
        'success' => true,
        'message' => 'test',
    ], 200 );
} );

Route::group( ['prefix' => 'auth'], function ( Router $route ) {
    // Login
    Route::post( 'login', [LoginController::class, 'login'] );
    // Register
    Route::post( 'register', [RegisterController::class, 'register'] );
    // Forget password
    Route::post( 'forget-password', [ForgotPasswordController::class, 'forget'] );
    // Reset password
    Route::post( 'reset-password', [ForgotPasswordController::class, 'reset'] );

    // Email verification
    Route::post( 'verify-email', [ProfileController::class, 'verifyEmail'] );
} );

Route::prefix( 'user' )->middleware( ['auth:sanctum', 'verified'] )->group( function () {

    // Get auth user details
    Route::get( 'profile', [ProfileController::class, 'index'] );
    // Update my profile
    Route::post( 'profile', [ProfileController::class, 'update'] );
    // Resend verification email
    Route::post( 'resend-verify-email', [ProfileController::class, 'resendVerificationMail'] )->withoutMiddleware( 'verified' );
    // Update password
    Route::post( 'password', [ProfileController::class, 'updatePassword'] );
    // Delete account
    Route::delete( 'delete-account', [ProfileController::class, 'deleteAccount'] );
    // Log the user out
    Route::post( 'auth/logout', [LoginController::class, 'logout'] );
} );