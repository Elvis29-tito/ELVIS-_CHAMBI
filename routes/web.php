<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EstudianteController;


Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// Página de inicio después de login
Route::get('/home', [HomeController::class, 'index'])->name('home');


// Listar estudiantes
Route::get('/estudiantes', [EstudianteController::class, 'index'])
     ->name('estudiantes.index');

// Formulario para crear estudiante
Route::get('/estudiantes/create', [EstudianteController::class, 'create'])
     ->name('estudiantes.create');

// Guardar estudiante nuevo
Route::post('/estudiantes', [EstudianteController::class, 'store'])
     ->name('estudiantes.store');
