@extends('app.layout')

@section('titulo')
    Pagina 3
@endsection

@section('contenido')
<div class="min-vh-100 d-flex justify-content-center align-items-center bg-light">
  <div class="card shadow border-0" style="max-width: 520px; width: 100%;">
    <div class="card-header bg-info text-white">
      <div class="fw-semibold">Calculadora básica</div>
    </div>
    <div class="card-body">
      <div class="mb-3">
        <label for="num1" class="form-label">Número 1</label>

        <input 
        type="number" 
        step="any" 
        name="num1"
        value="{{ old('num1') }}"
        class="form-control @error('num1') is-invalid @enderror" 
        id="num1" 
        placeholder="Ingresa el primer número" />
        @error('num1')
          <p class= "bg-red-500 text-white my-2 text-center p-2">
            {{$message}}
          </p>
        @enderror
      </div>

      <div class="mb-3">
        <label for="num2" class="form-label">Número 2</label>
        <input 
        type="number" 
        step="any" 
        name="num2"
        value="{{ old('num2') }}"
        class="form-control @error('num2') is-invalid @enderror" 
        id="num2" 
        placeholder="Ingresa el segundo número" />
        @error('num2')
          <p class= "bg-red-500 text-white my-2 text-center p-2">
            {{$message}}
          </p>
        @enderror

      </div>

      <div class="row g-2 mb-3">
        <div class="col-6 col-md-3">
          <button type="button" class="btn btn-primary w-100" data-op="+">Sumar</button>
        </div>
        <div class="col-6 col-md-3">
          <button type="button" class="btn btn-success w-100" data-op="-">Restar</button>
        </div>
        <div class="col-6 col-md-3">
          <button type="button" class="btn btn-danger w-100" data-op="*">Multiplicar</button>
        </div>
        <div class="col-6 col-md-3">
          <button type="button" class="btn btn-warning w-100" data-op="/">Dividir</button>
        </div>
      </div>

      <div>
        <label class="form-label">Resultado</label>
        <input id="resultado" class="form-control" type="text" value="0" readonly />
        <div id="errorMsg" class="form-text text-danger d-none"></div>
      </div>
    </div>
  </div>
</div>

<script>
(() => {
  const num1 = document.getElementById('num1');
  const num2 = document.getElementById('num2');
  const resultado = document.getElementById('resultado');
  const error = document.getElementById('errorMsg');

  const parseNum = (v) => {
    const n = parseFloat(v);
    return Number.isFinite(n) ? n : null;
  };

  const showError = (msg) => {
    error.textContent = msg;
    error.classList.remove('d-none');
  };

  const clearError = () => {
    error.textContent = '';
    error.classList.add('d-none');
  };

  const operate = (op) => {
    clearError();
    const a = parseNum(num1.value);
    const b = parseNum(num2.value);

    if (a === null || b === null) {
      showError('Ingresa números válidos en ambas cajas.');
      resultado.value = '';
      return;
    }

    let r;
    switch (op) {
      case '+': r = a + b; break;
      case '-': r = a - b; break;
      case '*': r = a * b; break;
      case '/':
        if (b === 0) {
          showError('No se puede dividir entre cero.');
          resultado.value = '';
          return;
        }
        r = a / b; break;
      default: return;
    }

    // Formato simple del resultado
    const s = Number.isInteger(r) ? r.toString() : r.toString();
    resultado.value = s;
  };

  document.querySelectorAll('[data-op]').forEach(btn =>
    btn.addEventListener('click', () => operate(btn.dataset.op))
  );
})();
</script>
@endsection
