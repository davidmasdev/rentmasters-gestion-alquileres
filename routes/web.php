<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ReviewController;

Route::get('/', function () {
    return view('welcome');
});


//Rutas para el listado y borrado de roles
Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
Route::delete('/roles/{id}', [RoleController::class, 'destroy'])->name('roles.destroy');

Route::resource('properties', PropertyController::class);
Route::resource('reviews', ReviewController::class);