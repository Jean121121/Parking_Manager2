<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CocheController;

Route::get('/', [CocheController::class, 'index'])->name('coches.index');

Route::get('/car', [CocheController::class, 'create'])->name('coches.create');


Route::post('/coche', function (Request $request) {
    return app(CocheController::class)->store($request);
})->name('coches.store');

Route::delete('/coche/{id}', function ($id) {
    return app(CocheController::class)->destroy($id);
})->name('coches.destroy');

Route::get('/buscar', [CocheController::class, 'search'])->name('coches.search');

Route::get('/advanced', [CocheController::class, 'advanced'])->name('coches.advanced');


