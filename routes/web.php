<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegistryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AuthController;


Route::get('/', [HomeController::class, 'index']);
Route::get('/', [HomeController::class, 'search'])->name('home.search');
// Route::get('/', [HomeController::class, 'search']);


// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/registry', [RegistryController::class, 'showForm'])->name('registry.form');
Route::post('/registry', [RegistryController::class, 'store'])->name('registry.store');
Route::get('/registry/success', [RegistryController::class, 'success'])->name('registry.success');

// Rutado para el perfil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/edit', [ProfileController::class, 'update'])->name('profile.update');
});


// Rutas para usuarios
Route::resource('users', UserController::class);

// Rutas para propiedades
Route::resource('properties', PropertyController::class);
// Route::get('/properties/{id}', [PropertyController::class, 'show'])->name('properties.show');
// Route::get('/properties', [PropertyController::class, 'search']);

// Rutas para alquileres
Route::resource('rents', RentController::class);

// Rutas para el listado y borrado de roles
Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
Route::delete('/roles/{id}', [RoleController::class, 'destroy'])->name('roles.destroy');

// Rutas para reseñas
Route::resource('reviews', ReviewController::class);

// Rutas para autenticación
Route::get('/login', [LoginController::class, 'showForm'])->name('login.form');
Route::post('/login', [LoginController::class, 'login']);

//Route::get('logout', '\App\Http\Controllers\LoginController@logout');
Route::get('logout', [LoginController::class, 'logout'])->name('logout');


Route::get('/mis-reservas', [RentController::class, 'misReservas'])->name('mis.reservas');
Route::get('/my-properties', [PropertyController::class, 'personal'])->name('properties.personal')->middleware('auth');
