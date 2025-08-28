@extends('layouts.sbadmin')
@section('title','Editar cliente') @section('page-title','Editar cliente')
@section('content')
@include('layouts.partials.alerts')

<div class="card shadow">
  <div class="card-header py-3 d-flex justify-content-between align-items-center">
    <h6 class="m-0 font-weight-bold text-primary">Editar #{{ $customer->id }}</h6>
    <a href="{{ route('customers.index') }}" class="btn btn-light btn-sm"><i class="fas fa-arrow-left"></i> Volver</a>
  </div>
  <div class="card-body">
    <form action="{{ route('customers.update',$customer) }}" method="POST" id="form-update" novalidate>
      @csrf @method('PUT')
      @include('customers._form', ['customer'=>$customer])
      <div class="text-right"><button class="btn btn-primary"><i class="fas fa-save"></i> Actualizar</button></div>
    </form>
    <hr class="my-4">
    <form action="{{ route('customers.destroy',$customer) }}" method="POST" class="d-inline form-delete" id="form-delete">
      @csrf @method('DELETE')
      <button type="button" class="btn btn-danger btn-delete"><i class="fas fa-trash"></i> Eliminar</button>
    </form>
  </div>
</div>
@endsection

@push('scripts')
  @include('partials.scripts-delete')
@endpush
