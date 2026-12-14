<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::resource('clientes', ClienteController::class);

Route::resource('categorias', CategoriaController::class)
    ->except(['show']);

Route::resource('productos', ProductoController::class)
    ->except(['destroy']);

Route::patch('productos/{producto}/estado', [ProductoController::class, 'cambiarEstado'])
    ->name('productos.estado');