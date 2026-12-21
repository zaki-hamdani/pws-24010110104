<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProvinceController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\DistrictController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('auth')
    ->group(function (){
    Route::post('login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::middleware('auth:api')
        ->group(function(){
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

// Province: wajib login
Route::middleware('auth:api')->group(function(){
    // Semua user yang login boleh membaca
    Route::apiResource('provinces', ProvinceController::class)
        ->only(['index', 'show']);
    
    // Hanya admin yang boleh menulis
    Route::apiResource('provinces', ProvinceController::class)
        ->except(['index', 'show'])
        ->middleware('can:manage-provinces');
});

Route::apiResource('provinces', ProvinceController::class);Route::get('provinces/{provinces}/cities', [CityController::class, 'byProvince']);
Route::get('cities/{city}/districts', [DistrictController::class, 'byCity']);
Route::apiResource('cities', CityController::class);
Route::apiResource('districts', DistrictController::class);