<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\MotorcycleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;

// Páginas Públicas (Vistas con DB)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/motos', [HomeController::class, 'motos'])->name('motos.public'); // Fixed: dedicated 'motos' method
Route::get('/rentar', [HomeController::class, 'rent'])->name('rentar');
Route::get('/contacto', [HomeController::class, 'contact'])->name('contacto');

// Formulario de Renta (Real a BD)
Route::post('/rentar', [RentalController::class, 'store'])->name('rentals.store');

// Autenticación Real de Laravel
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Registro (Added to fix 'falla' in login)
Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Panel Administrativo Protegido
Route::middleware('auth')->group(function () {
    Route::resource('clients', ClientController::class);
    Route::get('/inventory', [MotorcycleController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/create', [MotorcycleController::class, 'create'])->name('inventory.create');
    Route::post('/inventory/store', [MotorcycleController::class, 'store'])->name('inventory.store');
    Route::get('/inventory/{motorcycle}/edit', [MotorcycleController::class, 'edit'])->name('inventory.edit');
    Route::put('/inventory/{motorcycle}', [MotorcycleController::class, 'update'])->name('inventory.update');
    Route::delete('/inventory/{motorcycle}', [MotorcycleController::class, 'destroy'])->name('inventory.destroy');
});