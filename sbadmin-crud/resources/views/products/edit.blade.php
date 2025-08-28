@extends('layouts.sbadmin')

@section('title', 'Editar producto')
@section('page-title', 'Editar producto')

@section('content')
@include('layouts.partials.alerts')

<div class="card shadow">
  <div class="card-header py-3 d-flex justify-content-between align-items-center">
    <h6 class="m-0 font-weight-bold text-primary">
      Editar producto #{{ $product->id }}
    </h6>
    <a href="{{ route('products.index') }}" class="btn btn-light btn-sm">
      <i class="fas fa-arrow-left"></i> Volver
    </a>
  </div>
  <div class="card-body">
    <form action="{{ route('products.update', $product) }}" method="POST" id="form-update" novalidate>
      @csrf
      @method('PUT')
      @include('products._form', ['product' => $product])
      <div class="text-right">
        <button type="submit" class="btn btn-primary">
          <i class="fas fa-save"></i> Actualizar
        </button>
      </div>
    </form>
    <hr class="my-4">
  <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline form-delete" id="form-delete">
      @csrf
      @method('DELETE')
      <button type="button" class="btn btn-danger btn-delete">
        <i class="fas fa-trash"></i> Eliminar
      </button>
    </form>
  </div>
</div>
@endsection
@push('scripts')
  @include('products.scripts-delete')
@endpush
