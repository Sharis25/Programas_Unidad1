@extends('app.layout')

@section('titulo')
    Ayuda
@endsection

@section('contenido')

    <div class="min-vh-100 d-flex justify-content-center align-items-center">
        <div class="card border border-success border-2" style="width: 18rem;">
            <img src="{{asset('imagenes/imagen3.jpg')}}" class="card-img-top" alt="...">
            <div class="card-body">
                <p class="card-text">Hola soy Idali, un gusto tenerte aqui</p>
            </div>
        </div>
    </div>

@endsection