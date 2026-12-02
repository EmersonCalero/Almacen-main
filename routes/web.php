<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Solo para quien NO ha iniciado sesión
Route::middleware('guest')->group(function () {
    Route::livewire('/login', 'pages::auth.login')
        ->name('login');
});

// Solo para quien SÍ inició sesión: TODO el panel
Route::middleware('auth')->group(function () {
    Route::redirect('/', '/productos');

    Route::livewire('/productos', 'pages::productos.listados')
        ->name('productos.index');

    Route::livewire('/proveedores', 'pages::proveedores.listados')
        ->name('proveedores.index');

    // Registrar entradas y salidas + kardex
    Route::livewire('/movimientos/registrar', 'pages::movimientos.registrar')
        ->name('movimientos.registrar');

    // Cerrar sesión
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');
});