<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::livewire('/login', 'pages::auth.login')
        ->name('login');
});

Route::middleware('auth')->group(function () {
    Route::livewire('/productos', 'pages::productos.listados')
        ->name('productos.index');

    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');
});

Route::livewire('/proveedores', 'pages::proveedores.listados')->name('proveedores.index');

Route::middleware('guest')->group(function () {
 Route::livewire('/login', 'pages::auth.login')
 ->name('login');
});

Route::middleware('auth')->group(function () {
 Route::livewire('/productos',
 'pages::productos.listados')
 ->name('productos.index');
});
