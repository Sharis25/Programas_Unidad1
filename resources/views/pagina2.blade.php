@extends('app.layout')

@section('titulo')
    Pagina 2
@endsection

@section('contenido')
<div class="min-vh-100 d-flex justify-content-center align-items-center">
  <div class="card shadow-sm" style="max-width: 380px; width: 100%;">
    <div class="card-header text-center">Login</div>
    <div class="card-body">
      <form method="POST" action="#">
        @csrf

        <div class="mb-3">
          <label for="email" class="form-label">Correo electrónico</label>
          <input type="email" class="form-control" id="email" name="email" placeholder="tu@correo.com" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Contraseña</label>
          <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="remember" name="remember">
            <label class="form-check-label" for="remember">Recordarme</label>
          </div>

          <a href="#" class="small">¿Olvidaste tu contraseña?</a>
        </div>
        <button type="submit" class="btn btn-primary w-100">Ingresar</button>
      </form>
      
    </div>
  </div>
</div>
@endsection