@extends('layouts.sbadmin')
@section('title','Nuevo cliente') @section('page-title','Nuevo cliente')
@section('content')
@include('layouts.partials.alerts')

<div class="card shadow">
  <div class="card-header py-3 d-flex justify-content-between align-items-center">
    <h6 class="m-0 font-weight-bold text-primary">Crear</h6>
    <a href="{{ route('customers.index') }}" class="btn btn-light btn-sm"><i class="fas fa-arrow-left"></i> Volver</a>
  </div>
  <div class="card-body">
    <form action="{{ route('customers.store') }}" method="POST" novalidate>
      @csrf
      @include('customers._form', ['customer'=>$customer])
      <div class="text-right"><button class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button></div>
    </form>
  </div>
</div>
@endsection
