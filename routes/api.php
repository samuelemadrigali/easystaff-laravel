<?php

use App\Http\Controllers\BoatController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DestinationController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('/companies')->group(function () {
    Route::get('/', [CompanyController::class, 'index'])->middleware('can:viewAny,App\Models\Company');
    Route::get('/{company}', [CompanyController::class, 'show'])->middleware('can:view,company');
    Route::post('/', [CompanyController::class, 'store'])->middleware('can:create,App\Models\Company');
    Route::put('/{company}', [CompanyController::class, 'update'])->middleware('can:update,company');
    Route::patch('/{company}/visibility', [CompanyController::class, 'updateVisibility'])->middleware('can:update,company');
    Route::delete('/{company}', [CompanyController::class, 'destroy'])->middleware('can:delete,company');
});

Route::apiResource('boats', BoatController::class)->middleware('auth:sanctum');
Route::apiResource('destinations', DestinationController::class)->middleware('auth:sanctum');

Route::get('/loggedin', function () {
    return response()->json(['message' => 'User is logged in'], 200);
})->name('loggedin')->middleware('auth:sanctum');
