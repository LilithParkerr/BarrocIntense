<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\InkoopController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\CEOController;


Route::get('/', function () {
    return view('welcome');
});

Route::resource('finance', FinanceController::class);
Route::resource('inkoop', InkoopController::class);
Route::resource('sales', SalesController::class);
Route::resource('maintenance', MaintenanceController::class);
Route::resource('ceo', CEOController::class);


