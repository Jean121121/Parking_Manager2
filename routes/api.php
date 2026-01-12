<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Coche;

// a) listar usuarios con coches, ordenados por apellido
Route::get('/users', function () {
    return User::with('coches')
        ->orderBy('apellido')
        ->orderBy('name')
        ->get();
});

// b) detalles de un usuario por id
Route::get('/users/{id}', function ($id) {
    return User::with('coches')->findOrFail($id);
});

// c) últimos 10 coches que entraron
Route::get('/cars/latest', function () {
    return Coche::with('user')
        ->orderByDesc('created_at')
        ->take(10)
        ->get();
});
