<?php

use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\ProvinceController;
use Illuminate\Support\Facades\Route;

// Province (CRUD lengkap, tanpa autentikasi)
Route::apiResource('provinces', ProvinceController::class);

// Tugas 1: City
Route::get('provinces/{province}/cities', [CityController::class, 'byProvince']);
Route::apiResource('cities', CityController::class);