<?php

use App\Http\Controllers\AirlineController;
use App\Http\Controllers\AirportController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\PassenerController;
use App\Http\Controllers\PlaneController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;


Route::post('/logout', [AuthController::class, 'logout']);


//Route::post('/register-load-image/', [AuthController::class, 'imageLoad']);
//Route::delete('/deleteImage/{user_id}', [AuthController::class, 'deleteImage']);
Route::post('/upload-image', [ImageController::class, 'store']);



Route::post('/create-airline', [AirlineController::class, 'create']);
Route::post('/add-meal', [AirlineController::class, 'addMeal']);



Route::post('/create-plane', [PlaneController::class, 'create']);
Route::post('/add-seat', [PlaneController::class, 'addSeat']);




Route::post('/create-airport', [AirportController::class, 'create']);
Route::post('/add-lcation/{lang}/{lat}', [AirportController::class, 'addLocation']);


Route::prefix('/passengers')->group(function () {
    Route::get('/index', [PassenerController::class, 'index']);
    Route::put('/update/{passenger}', [PassenerController::class, 'update']);
   // Route::delete('/delete/{passenger}', [PassenerController::class, 'destroy']);
    Route::post('/create', [PassenerController::class, 'store']);
});


Route::prefix('/flights')->group(function () {
    Route::get('/index', [FlightController::class, 'index']);
    Route::get('/search/{airport}', [FlightController::class, 'fromSearch']);
    Route::post('/create', [FlightController::class, 'create']);
    Route::get('/search', [FlightController::class, 'multiSearch']);
    Route::put('/update/{flight}', [FlightController::class, 'update']);
    Route::get('/get-ticket-details/{id}', [FlightController::class, 'showAllTickets']);
    Route::post('/add-weight', [FlightController::class, 'addWeight']);
});


Route::post('/book-a-flight', [TicketController::class, 'book']); // ->middleware(BookValidate::class);
Route::delete('/soft-delete/{ticket}', [TicketController::class, 'softDelete']);
Route::delete('/hard-delete/{ticket}', [TicketController::class, 'hardDelete']);
Route::get('/ticket/{ticket}', [TicketController::class, 'ticketDetails']);



Route::fallback(function () {
    return response()->json([
        'val' => 'not found',
    ]);
});





