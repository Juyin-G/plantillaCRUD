<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DesarrolladorController;
use App\Http\Controllers\VideojuegoController;

Route::get('/', function () {
    return view('welcome');
})->name('dashboard');

Route::resource('videojuegos', VideojuegoController::class);
Route::resource('desarrolladores', DesarrolladorController::class);

Route::resource('desarrolladores', DesarrolladorController::class)
     ->parameters(['desarrolladores' => 'desarrollador']);
