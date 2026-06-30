<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Ceria\DriverController as CeriaDriverController;
use App\Http\Controllers\Api\Ceria\StudentController;
use App\Http\Controllers\Api\Satria\DriverController as SatriaDriverController;
// PERBAIKAN DI BARIS INI: Menambahkan ...\Satria\...
use App\Http\Controllers\Api\Satria\SyncController; 
use App\Http\Controllers\Api\SchoolController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public route
Route::post('/login', [AuthController::class, 'login']);

// All routes inside this group require authentication
Route::middleware('auth:sanctum')->group(function () {
    
    Route::post('/logout', [AuthController::class, 'logout']);
    
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::get('/schools', [SchoolController::class, 'index']);

    // Ceria Student/Parent Routes
    Route::prefix('ceria/student')->group(function () {
        Route::get('/profile', [StudentController::class, 'profile']);
        Route::post('/profile', [StudentController::class, 'updateProfile']);
        Route::get('/route', [StudentController::class, 'route']);
    });
    
    // Ceria Driver Routes
    Route::prefix('ceria/driver')->group(function () {
        Route::get('/students', [CeriaDriverController::class, 'assignedStudents']);
        Route::post('/scan', [CeriaDriverController::class, 'recordScan']);
        Route::post('/location', [CeriaDriverController::class, 'updateLocation']);
    });
    
    // Satria Driver Routes
    Route::prefix('satria/driver')->group(function () {
        Route::get('/fleets', [SatriaDriverController::class, 'availableFleets']);
        Route::post('/log-passenger', [SatriaDriverController::class, 'logPassenger']);
        Route::post('/log-school-passenger', [SatriaDriverController::class, 'logSchoolPassenger']);
        Route::get('/history', [SatriaDriverController::class, 'getHistory']);
    });
    
    // Sync Routes
    Route::prefix('satria/sync')->group(function () {
        Route::post('/firebase-to-database', [SyncController::class, 'syncFirebaseToDatabase']);
        Route::post('/trigger', [SyncController::class, 'triggerSync']);
    });
    
});

// Public routes for map data
Route::get('/drivers/{ids}', function (Request $request) {
    $ids = explode(',', $request->ids);
    return \App\Models\Driver::with('user')->whereIn('id', $ids)->get();
});
Route::get('/fleets/{ids}', function (Request $request) {
    $ids = explode(',', $request->ids);
    return \App\Models\Fleet::whereIn('id', $ids)->get();
});