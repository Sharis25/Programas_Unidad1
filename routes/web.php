<?php

use App\Http\Controllers\LinkController;
use App\Http\Controllers\RutasController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/ayuda',[Rutascontroller::class,('mostrarAyuda')])->name('mostrarA');
Route::get('pagina1',[RutasController::class,('mostrarP1')])->name('mostrarp1');
Route::get('pagina2',[RutasController::class,('mostrarP2')])->name('mostrarp2');
Route::get('pagina3',[RutasController::class,('mostrarP3')])->name('mostrarp3');


