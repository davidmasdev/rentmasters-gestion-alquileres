<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas para usuarios
Route::resource('users', UserController::class);

// Rutas para propiedades
Route::resource('properties', PropertyController::class);

// Rutas para alquileres
Route::resource('rents', RentController::class);

// Rutas para el listado y borrado de roles
Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
Route::delete('/roles/{id}', [RoleController::class, 'destroy'])->name('roles.destroy');

// Rutas para reseñas
Route::resource('reviews', ReviewController::class);

// Rutas para autenticación
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('auth.login');
// Route::post('/login', [LoginController::class, 'login']);
