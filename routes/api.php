<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CategoryController;
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function () {

Route::post('/logout',[AuthController::class,'logout']);
Route::get('/user',[AuthController::class,'user'])->middleware('is-admin');

});

// category routes
Route::get('/categories',[CategoryController::class,'index']);
Route::get('/categories/{category}',[CategoryController::class,'show']);
Route::post('/categories',[CategoryController::class,'store'])->name('categories.store')->middleware('auth:sanctum','is-admin');
Route::delete('/categories/{category}',[CategoryController::class,'destroy'])->middleware('auth:sanctum','is-admin');
Route::post('/categories/{category}',[CategoryController::class,'update'])->middleware('auth:sanctum','is-admin');
Route::patch('/categories/{category}/toggle',[CategoryController::class,'toggle'])->middleware('auth:sanctum','is-admin');



// event routes
Route::get('/events',[EventController::class,'index']);
Route::get('/events/{event}',[EventController::class,'show']);
Route::post('/events',[EventController::class,'store'])->name('events.store')->middleware('auth:sanctum','is-admin');
Route::delete('/events/{event}',[EventController::class,'destroy'])->middleware('auth:sanctum','is-admin');
Route::post('/events/{event}',[EventController::class,'update'])->middleware('auth:sanctum','is-admin');
Route::patch('/events/{event}/toggle',[EventController::class,'toggle'])->middleware('auth:sanctum','is-admin');
// booking routes
Route::get('/bookings',[BookingController::class,'index']);
Route::get('/bookings/{booking}',[BookingController::class,'show']);
Route::post('/bookings',[BookingController::class,'store'])->name('bookings.store')->middleware('auth:sanctum','is-admin');
Route::delete('/bookings/{booking}',[BookingController::class,'destroy'])->middleware('auth:sanctum','is-admin');
Route::post('/bookings/{booking}',[BookingController::class,'update'])->middleware('auth:sanctum','is-admin');
Route::patch('/bookings/{booking}/toggle',[BookingController::class,'toggle'])->middleware('auth:sanctum','is-admin');