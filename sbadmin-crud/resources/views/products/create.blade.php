@extends('layouts.sbadmin')

@section('title', 'Nuevo producto')
@section('page-title', 'Nuevo producto')

@section('content')
@include('layouts.partials.alerts')

<div class="card shadow">
  <div class="card-header py-3 d-flex justify-content-between align-items-center">
    <h6 class="m-0 font-weight-bold text-primary">Crear producto</h6>
    <a href="{{ route('products.index') }}" class="btn btn-light btn-sm">
      <i class="fas fa-arrow-left"></i> Volver
    </a>
  </div>
  <div class="card-body">
    <form action="{{ route('products.store') }}" method="POST" novalidate>
      @csrf
      @include('products._form', ['product' => $product])

      <div class="text-right">
        <button type="submit" class="btn btn-primary">
          <i class="fas fa-save"></i> Guardar
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
