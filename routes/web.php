<?php

use App\Http\Controllers\FinanceController;
use App\Http\Controllers\InkoopController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalesController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::resource('finance', FinanceController::class);
Route::resource('inkoop', InkoopController::class);
Route::resource('sales',SalesController::class);
Route::resource('maintenance', MaintenanceController::class);
require __DIR__.'/auth.php';
