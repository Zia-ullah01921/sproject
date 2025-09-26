<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;

Route::get('/', function () {
    return view('welcome');
});
//  crud ke routs he ya 
Route::middleware('check1')->group(function (){
 Route::get('/customer/home',[CustomerController::class, 'home'])->name('home');

});
Route::prefix('customer')->group(function (){
    Route::post('/save',[CustomerController::class, 'customerSave'])->name('customer.save');
    Route::get('/delete/{id}',[CustomerController::class, 'customerDelete'])->name('customer.delete');
    Route::get('/edit/{id}',[CustomerController::class, 'customerEdit'])->name('customer.edit');
    Route::post('/update/{id}',[CustomerController::class, 'customerUpdate'])->name('customer.update');
});
