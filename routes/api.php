<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RoomApiController;
use App\Http\Controllers\Api\ComplaintApiController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// API daftar kamar
Route::get('/rooms', [RoomApiController::class, 'index']);

// API pengaduan
Route::get('/complaint-rooms', [ComplaintApiController::class, 'rooms']);
Route::post('/complaints', [ComplaintApiController::class, 'store']);