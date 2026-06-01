<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\QurbanController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/animals', [QurbanController::class, 'getAnimals']);
Route::post('/animals', [QurbanController::class, 'storeAnimalWithMudhohi']);
Route::put('/animals/{id}/status', [QurbanController::class, 'updateAnimalStatus']);
Route::post('/coupons/scan', [QurbanController::class, 'scanCoupon']);