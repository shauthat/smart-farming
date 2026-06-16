<?php

use App\Http\Controllers\WebControllers\AuthController;
use App\Http\Controllers\WebControllers\DashboardController;
use App\Http\Controllers\WebControllers\NodeController;
use App\Http\Controllers\WebControllers\NodeSendLogController;
use App\Http\Controllers\WebControllers\PlantController;
use App\Http\Controllers\WebControllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('index', [
        'title' => 'Smart Farming',
    ]);
});

Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'index')->name('login')->middleware('guest');
    Route::post('/login', 'authenticate');
    Route::get('/logout', 'logout')->name('logout')->middleware('auth');
});

Route::middleware('auth')->prefix('/dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
});


Route::middleware('auth')->prefix('/nodes')->name('nodes.')->group(function () {
    Route::get('/', [NodeController::class, 'index'])->name('index');
    Route::post('/', [NodeController::class, 'store'])->name('store');
    Route::get('/{node}', [NodeController::class, 'show'])->name('show');
    Route::get('/{node}/edit', [NodeController::class, 'edit'])->name('edit');
    Route::put('/{node}', [NodeController::class, 'update'])->name('update');
    Route::delete('/{node}', [NodeController::class, 'destroy'])->name('destroy');
});

Route::middleware('auth')->prefix('/tanaman')->name('plants.')->group(function () {
    Route::get('/', [PlantController::class, 'index'])->name('index');
    Route::post('/', [PlantController::class, 'store'])->name('store');
    Route::get('/{plant}/edit', [PlantController::class, 'edit'])->name('edit');
    Route::put('/{plant}', [PlantController::class, 'update'])->name('update');
    Route::delete('/{plant}', [PlantController::class, 'destroy'])->name('destroy');
});

Route::middleware('auth')->prefix('/log-pengiriman')->name('node-send-logs.')->group(function () {
    Route::get('/', [NodeSendLogController::class, 'index'])->name('index');
});

Route::middleware('auth')->prefix('/profile')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('index');
});
