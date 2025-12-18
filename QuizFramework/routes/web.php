<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\adminController;
use App\Http\Controllers\MenuController;

Route::get('/', [adminController::class,'index'])->name('dashboard');
Route::get('/datatable', [adminController::class,'datatable'])->name('datatable');
Route::resource('menus', MenuController::class);