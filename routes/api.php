<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('attendance')->group(function () {
    Route::post('/scan', [AttendanceController::class, 'scan']);
    Route::post('/register', [AttendanceController::class, 'registerCard']);
    Route::get('/today', [AttendanceController::class, 'todayReport']);
});

Route::get('/students', [AttendanceController::class, 'students']);