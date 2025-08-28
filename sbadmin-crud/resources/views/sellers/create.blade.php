@extends('layouts.sbadmin')
@section('title','Nuevo vendedor') @section('page-title','Nuevo vendedor')
@section('content')
@include('layouts.partials.alerts')

<div class="card shadow">
  <div class="card-header py-3 d-flex justify-content-between align-items-center">
    <h6 class="m-0 font-weight-bold text-primary">Crear</h6>
    <a href="{{ route('sellers.index') }}" class="btn btn-light btn-sm"><i class="fas fa-arrow-left"></i> Volver</a>
  </div>
  <div class="card-body">
    <form action="{{ route('sellers.store') }}" method="POST" novalidate>
      @csrf
      @include('sellers._form', ['seller'=>$seller])
      <div class="text-right"><button class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button></div>
    </form>
  </div>
</div>
@endsection
