<?php

use App\Http\Controllers\PackageController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login',[UserController::class,'showLogin']);
Route::post('/login',[UserController::class,'login']);

Route::middleware('auth')->group(
    function() {
        Route::get('/dashboard',[UserController::class,'dashboard']);

        Route::get('/dashboard/packages',[PackageController::class,'showpackages'])->name('admin.packages');
        Route::post('/dashboard/packages',[PackageController::class,'create'])->name('admin.createpackages');
    }
);