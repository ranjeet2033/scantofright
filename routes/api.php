<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CustomerController;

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

// Public routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/google-login', [AuthController::class, 'googleLogin']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
Route::post('/register-device', [CustomerController::class, 'registerDevice']);
Route::get('/track/{trackingNumber}', [CustomerController::class, 'trackShipmentPublic']);
Route::get('/countries', [CustomerController::class, 'countries']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'me']);

    // Shipments / Declarations
    Route::get('/shipments', [CustomerController::class, 'shipments']);
    Route::get('/shipments/{trackingNumber}', [CustomerController::class, 'trackShipment']);
    Route::post('/shipments', [CustomerController::class, 'storeBooking']);
    Route::put('/shipments/{id}', [CustomerController::class, 'updateShipment']);
    Route::delete('/shipments/{id}', [CustomerController::class, 'deleteShipment']);

    // Quotes
    Route::get('/quotes', [CustomerController::class, 'quotes']);
    Route::get('/quotes/{id}', [CustomerController::class, 'showQuote']);
    Route::post('/quotes', [CustomerController::class, 'storeQuote']);
    Route::post('/quotes/{id}/accept', [CustomerController::class, 'acceptQuote']);
    Route::post('/quotes/{id}/reject', [CustomerController::class, 'rejectQuote']);

    // Other modules
    Route::get('/pickups', [CustomerController::class, 'pickups']);
    Route::get('/orders', [CustomerController::class, 'orders']);
    Route::get('/billing', [CustomerController::class, 'billing']);
    Route::get('/payments', [CustomerController::class, 'payments']);
    Route::get('/address-book', [CustomerController::class, 'addressBook']);
    Route::get('/support', [CustomerController::class, 'support']);
    Route::post('/support', [CustomerController::class, 'storeTicket']);
    Route::get('/contact', [CustomerController::class, 'contact']);
    Route::get('/profile', [CustomerController::class, 'profile']);
    Route::post('/profile', [CustomerController::class, 'updateProfile']);
    Route::post('/profile/password', [CustomerController::class, 'updatePassword']);
    Route::delete('/account', [CustomerController::class, 'deleteAccount']);
});
