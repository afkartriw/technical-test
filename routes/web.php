<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('inventory', InventoryController::class);    
        
});

// dashboard pages
Route::get('/', function () {
    return view('welcome');
});


require __DIR__.'/auth.php';