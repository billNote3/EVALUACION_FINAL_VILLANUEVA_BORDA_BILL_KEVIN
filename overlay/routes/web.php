<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CampaniaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonacionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrganizacionController;
use App\Http\Controllers\VoluntariadoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas web de Respaldo Sur (arquitectura MVC)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Autenticación (solo invitados). El login tiene límite de 5 intentos por minuto.
Route::middleware('guest')->group(function () {
    Route::get('/ingresar', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/ingresar', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.post');
});

// Rutas protegidas (requieren sesión iniciada). Deben ir antes de las públicas
// para que /organizaciones/create no se confunda con /organizaciones/{id}.
Route::middleware('auth')->group(function () {
    Route::post('/salir', [AuthController::class, 'logout'])->name('logout');
    Route::get('/panel', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('organizaciones', OrganizacionController::class)
        ->except(['index', 'show'])->parameters(['organizaciones' => 'organizacion']);

    Route::resource('campanias', CampaniaController::class)
        ->except(['index', 'show'])->parameters(['campanias' => 'campania']);

    Route::resource('donaciones', DonacionController::class)
        ->except(['show'])->parameters(['donaciones' => 'donacion']);
    Route::patch('/donaciones/{donacion}/estado', [DonacionController::class, 'cambiarEstado'])
        ->name('donaciones.estado');

    Route::resource('voluntariados', VoluntariadoController::class)
        ->except(['show'])->parameters(['voluntariados' => 'voluntariado']);
    Route::patch('/voluntariados/{voluntariado}/estado', [VoluntariadoController::class, 'cambiarEstado'])
        ->name('voluntariados.estado');
});

// Rutas públicas (consulta)
Route::resource('organizaciones', OrganizacionController::class)
    ->only(['index', 'show'])->parameters(['organizaciones' => 'organizacion']);

Route::resource('campanias', CampaniaController::class)
    ->only(['index', 'show'])->parameters(['campanias' => 'campania']);
