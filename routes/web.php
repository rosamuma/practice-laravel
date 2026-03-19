<?php

use App\Http\Controllers\Dashboard\estudianteController;
use Illuminate\Support\Facades\Route;

Route::get('/user', function () {
    return view('welcome');
});

/*Route::get('/index', function(){
    $name = 'Rosie';
    return view('index', ['name' => $name]);
})->name('index');*/

Route::get('/saludo', function(){
    $nombre = 'Rosie';

    $saludos = [
        "Hola $nombre, bienvenida al sistema",
        "Buenos días $nombre",
        "Saludos $nombre",
        "Bienvenida $nombre a Laravel",
        "Hola $nombre, todo funciona bien"
    ];
    return view('saludo', ['saludos' => $saludos]);
})->name('saludo');

Route::get('/index', [estudianteController::class, 'index']);

Route::get('/estudiantes/create', [estudianteController::class, 'create']);

Route::post('/estudiantes/store', [estudianteController::class, 'store']);

Route::get('/estudiantes/edit/{estudiante}', [estudianteController::class, 'edit']);

Route::post('estudiantes/update/{estudiante}', [estudianteController::class, 'update']);

Route::get('/estudiantes/delete/{estudiante}', [estudianteController::class, 'destroy']);


