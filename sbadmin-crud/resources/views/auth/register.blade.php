@extends('layouts.guest')
@section('title', 'Crear cuenta')
@section('content')
<div class="card o-hidden border-0 shadow-lg my-5">
  <div class="card-body p-0">
    <div class="p-5">
      <div class="text-center mb-4">
        <h1 class="h4 text-gray-900">Crear cuenta</h1>
      </div>

      @include('layouts.partials.alerts')

      <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf

        <div class="form-group">
          <label for="name">Nombre</label>
          <input id="name" type="text" name="name" value="{{ old('name') }}"
                 class="form-control @error('name') is-invalid @enderror" required autofocus>
          @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
          <label for="email">Correo</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}"
                 class="form-control @error('email') is-invalid @enderror" required>
          @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
          <label for="password">Contraseña</label>
          <input id="password" type="password" name="password"
                 class="form-control @error('password') is-invalid @enderror" required>
          @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
          <label for="password_confirmation">Confirmar contraseña</label>
          <input id="password_confirmation" type="password" name="password_confirmation"
                 class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Registrarme</button>
      </form>

      <hr>
      <div class="text-center">
        <a class="small" href="{{ route('login') }}">¿Ya tienes cuenta? Inicia sesión</a>
      </div>
    </div>
  </div>
</div>
@endsection
