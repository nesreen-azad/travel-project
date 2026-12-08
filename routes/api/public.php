<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PermissionController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']); // ->middleware('throttle:register')
Route::post('/login', [AuthController::class, 'login']); // ->middleware('throttle:login')

Route::post('/set-local/{lang}', function (string $lang) {
    $lang ? App::setLocale($lang) : App::setLocale('en');
});
