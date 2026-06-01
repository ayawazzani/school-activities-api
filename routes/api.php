<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\CoachController;
use App\Http\Controllers\Api\RegistrationController;
Route::post('/registrations', [RegistrationController::class, 'store']);
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ProfileController;

Route::get('/profile/{id}', [ProfileController::class, 'show']);
Route::put('/profile/{id}', [ProfileController::class, 'update']);
Route::get('/dashboard/stats', [DashboardController::class, 'stats']);

Route::post('/attendance', [AttendanceController::class, 'store']);
Route::get('/attendance/{activity_id}', [AttendanceController::class, 'byActivity']);
Route::get(
    '/activities/{id}/students',
    [RegistrationController::class, 'activityStudents']
);

Route::apiResource('coaches', CoachController::class);

Route::apiResource('students', StudentController::class);
Route::apiResource('activities', ActivityController::class);

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/me', [AuthController::class, 'me']);

});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
