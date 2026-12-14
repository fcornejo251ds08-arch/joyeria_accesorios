<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

// Solo para quien NO ha iniciado sesión
Route::middleware('guest')->group(function () {
    Route::get('/login', [SesionController::class, 'create'])
        ->name('login');
    Route::post('/login', [SesionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

// Solo para quien SÍ inició sesión
Route::middleware('auth')->group(function () {
    Route::get('/', fn () => view('inicio'))->name('inicio');
    Route::post('/logout', [SesionController::class, 'destroy'])
        ->name('logout');

    // Solo administrador
    Route::middleware('rol:administrador')->group(function () {
        Route::resource('categorias', CategoriaController::class)
            ->only(['create', 'store', 'edit', 'update', 'destroy']);

        Route::resource('clientes', ClienteController::class)
            ->only(['destroy']);

        Route::resource('productos', ProductoController::class)
            ->only(['create', 'store', 'edit', 'update']);
        Route::patch('productos/{producto}/estado', [ProductoController::class, 'cambiarEstado'])
            ->name('productos.estado');

        Route::resource('ventas', VentaController::class)
            ->only(['destroy']);

        Route::resource('usuarios', UsuarioController::class)
            ->parameters(['usuarios' => 'usuario'])
            ->except(['show']);
    });

    // Administrador y vendedor
    Route::middleware('rol:administrador,vendedor')->group(function () {
        Route::resource('clientes', ClienteController::class)
            ->only(['create', 'store', 'edit', 'update']);

        Route::resource('ventas', VentaController::class)
            ->only(['create', 'store']);

        Route::resource('reservas', ReservaController::class)
            ->only(['create', 'store', 'edit', 'update']);
    });

    // Cualquier usuario autenticado (lectura — siempre al final)
    Route::resource('categorias', CategoriaController::class)
        ->only(['index', 'show']);
    Route::resource('clientes', ClienteController::class)
        ->only(['index', 'show']);
    Route::resource('productos', ProductoController::class)
        ->only(['index', 'show']);
    Route::resource('ventas', VentaController::class)
        ->only(['index', 'show']);
    Route::patch('reservas/{reserva}/estado', [ReservaController::class, 'cambiarEstado'])
        ->name('reservas.estado');
    Route::resource('reservas', ReservaController::class)
        ->only(['index', 'show']);
});