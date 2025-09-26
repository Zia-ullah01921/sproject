<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Customer;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UserController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('getdata',[CustomerController::class, 'getData']);
Route::post('/data-save',[CustomerController::class, 'datasave']);
Route::get('/data-delete/{id}',[CustomerController::class, 'dataDelete']);
Route::post('/data-update/{id}',[CustomerController::class, 'dataUpdate']);


// ya route ha http ke maded ke api ko call kerne ke leye 
Route::get('user',[UserController::class,'userGet']);