<?php

use App\Http\Controllers\ApiControllers\AuthController;
use App\Http\Controllers\ApiControllers\DashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiControllers\DhtController;
use App\Http\Controllers\ApiControllers\NodeSendLogController;
use App\Http\Controllers\ApiControllers\PlantController;
use App\Http\Controllers\ApiControllers\ProfileController;
use App\Http\Controllers\ApiControllers\SoilMoistureController;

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

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::controller(AuthController::class)->group(function () {
    Route::post('/login', 'authenticate');
    Route::post('/logout', 'logout')->middleware('auth:sanctum');
});

Route::middleware('auth:sanctum')->prefix('dashboard')->name('api.dashboard.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
});

Route::middleware('auth:sanctum')->prefix('plants')->name('api.plants.')->group(function () {
    Route::get('/{plant}', [PlantController::class, 'show'])->name('show');
    Route::get('/{plant}/soil-moistures', [PlantController::class, 'showSoilMoistures'])->name('show.soilMoistures');
});

Route::middleware('auth:sanctum')->prefix('logs')->name('api.logs.')->group(function () {
    Route::get('/', [NodeSendLogController::class, 'index'])->name('index');
});

Route::middleware('auth:sanctum')->prefix('profile')->name('api.profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('index');
});

Route::prefix('sensor/dht')->name('api.dht.')->group(function () {
    Route::post('/', [DhtController::class, 'store'])->name('store');
});

Route::prefix('sensor/soil-moisture')->name('api.soil-moisture.')->group(function () {
    Route::post('/', [SoilMoistureController::class, 'store'])->name('store');
});
