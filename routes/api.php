<?php

use App\Http\Controllers\BoatController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DestinationController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('/companies')->group(function () {
    Route::get('/', [CompanyController::class, 'index']);
    Route::get('/{company}', [CompanyController::class, 'show']);
    Route::post('/', [CompanyController::class, 'store']);
    Route::put('/{company}', [CompanyController::class, 'update']);
    Route::patch('/{company}/visibility', [CompanyController::class, 'updateVisibility']);
    Route::delete('/{company}', [CompanyController::class, 'destroy']);
});

Route::apiResource('boats', BoatController::class)->middleware('auth:sanctum');
Route::apiResource('destinations', DestinationController::class)->middleware('auth:sanctum');

Route::get('/loggedin', function () {
    return response()->json(['message' => 'User is logged in'], 200);
})->name('loggedin')->middleware('auth:sanctum');
