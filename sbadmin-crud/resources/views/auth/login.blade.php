@extends('layouts.guest')
@section('title', 'Iniciar sesión')
@section('content')
<div class="card o-hidden border-0 shadow-lg my-5">
  <div class="card-body p-0">
    <div class="p-5">
      <div class="text-center mb-4">
        <h1 class="h4 text-gray-900">¡Bienvenido!</h1>
        <p class="text-muted mb-0">Ingresa con tu cuenta</p>
      </div>

      @include('layouts.partials.alerts')

      <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        <div class="form-group">
          <label for="email">Correo</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}"
                 class="form-control @error('email') is-invalid @enderror" required autofocus>
          @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
          <label for="password">Contraseña</label>
          <input id="password" type="password" name="password"
                 class="form-control @error('password') is-invalid @enderror" required>
          @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group d-flex justify-content-between align-items-center">
          <div class="custom-control custom-checkbox small">
            <input type="checkbox" class="custom-control-input" id="remember" name="remember">
            <label class="custom-control-label" for="remember">Recordarme</label>
          </div>
          <a class="small" href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Ingresar</button>
      </form>

      <hr>
      <div class="text-center">
        <a class="small" href="{{ route('register') }}">Crear una cuenta</a>
      </div>
    </div>
  </div>
</div>
@endsection
