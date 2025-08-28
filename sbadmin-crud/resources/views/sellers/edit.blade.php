@extends('layouts.sbadmin')
@section('title','Editar vendedor') @section('page-title','Editar vendedor')
@section('content')
@include('layouts.partials.alerts')

<div class="card shadow">
  <div class="card-header py-3 d-flex justify-content-between align-items-center">
    <h6 class="m-0 font-weight-bold text-primary">Editar #{{ $seller->id }}</h6>
    <a href="{{ route('sellers.index') }}" class="btn btn-light btn-sm"><i class="fas fa-arrow-left"></i> Volver</a>
  </div>
  <div class="card-body">
    <form action="{{ route('sellers.update',$seller) }}" method="POST" id="form-update" novalidate>
      @csrf @method('PUT')
      @include('sellers._form', ['seller'=>$seller])
      <div class="text-right"><button class="btn btn-primary"><i class="fas fa-save"></i> Actualizar</button></div>
    </form>

    <hr class="my-4">

    <form action="{{ route('sellers.destroy',$seller) }}" method="POST" class="d-inline form-delete" id="form-delete">
      @csrf @method('DELETE')
      <button type="button" class="btn btn-danger btn-delete"><i class="fas fa-trash"></i> Eliminar</button>
    </form>
  </div>
</div>
@endsection

@push('scripts')
  @include('partials.scripts-delete')
@endpush
