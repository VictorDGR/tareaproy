<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/tareas', fn() => view('tareas'));
Route::get('/usuarios', fn() => view('usuarios'));
Route::get('/publicaciones', fn() => view('publicaciones'));
