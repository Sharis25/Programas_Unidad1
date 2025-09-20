<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RutasController extends Controller
{
    public function mostrarAyuda(){

        return view('ayuda');
    }
    public function mostrarP1(){
        return view('pagina1');
    }

    public function mostrarP2(){
        return view('pagina2');
    }

    public function mostrarP3(){
        return view('pagina3');
    }
}