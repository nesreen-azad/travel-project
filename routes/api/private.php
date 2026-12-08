<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AirlineController;
use App\Http\Controllers\AirportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\PassengerController;
use App\Http\Controllers\PlaneController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::post('/logout', [AuthController::class, 'logout']);
Route::prefix('/user')->group(function () {
    Route::post('/add', [AdminController::class, 'addUser']);
    Route::put('/status/{user}', [AdminController::class, 'changeStatus']);
    Route::put('/update/{user}', [AdminController::class, 'update']);
    Route::get('/show-permission', [AdminController::class, 'showPermissions']);
});

Route::prefix('/airline')->group(function () {
    Route::post('/create', [AirlineController::class, 'create']);
    Route::post('/add-meal', [AirlineController::class, 'addMeal']);
});

Route::prefix('/plane')->group(function () {
    Route::post('/create', [PlaneController::class, 'create']);
    Route::post('/add-seat', [PlaneController::class, 'addSeat']);
});

Route::prefix('/airport')->group(function () {
    Route::post('/create', [AirportController::class, 'create']);
});

Route::prefix('/passengers')->group(function () {
    Route::get('/index', [PassengerController::class, 'index']);
    Route::put('/update/{passenger}', [PassengerController::class, 'update']);
    Route::post('/create', [PassengerController::class, 'store']);
});

Route::prefix('/flights')->group(function () {
    Route::get('/index', [FlightController::class, 'index']);
    Route::get('/search/', [FlightController::class, 'search']);
    Route::post('/create', [FlightController::class, 'create']);
    Route::put('/update/{flight}', [FlightController::class, 'update']);
    Route::get('/get-ticket-details/{id}', [FlightController::class, 'showAllTickets']);
    Route::post('/add-weight', [FlightController::class, 'addWeight']);
});

Route::prefix('/ticket')->group(function () {
    Route::post('/book-a-flight', [TicketController::class, 'book']);
    Route::delete('/soft-delete/{ticket}', [TicketController::class, 'softDelete']);
    Route::delete('/hard-delete/{ticket}', [TicketController::class, 'hardDelete']);

});

Route::fallback(function () {
    return response()->json([
        'val' => 'not found',
    ]);
});
