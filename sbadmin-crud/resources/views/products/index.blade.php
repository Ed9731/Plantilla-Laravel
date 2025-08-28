@extends('layouts.sbadmin')

@section('title', 'Productos')
@section('page-title', 'Productos')

@section('content')
@include('layouts.partials.alerts')

<div class="card shadow mb-4">
  <div class="card-header py-3">
    <div class="d-flex align-items-center justify-content-between">
      <h6 class="m-0 font-weight-bold text-primary">Listado</h6>
      <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus-circle"></i> Nuevo
      </a>
    </div>
  </div>

  <div class="card-body">
    <form class="form-inline mb-3" method="GET" action="{{ route('products.index') }}">
      <div class="input-group">
        <input type="text" class="form-control" name="q" placeholder="Buscar por nombre/descr." value="{{ $q }}">
        <div class="input-group-append">
          <button class="btn btn-outline-primary" type="submit">
            <i class="fas fa-search"></i>
          </button>
        </div>
      </div>
    </form>
    <div class="table-responsive">
      <table class="table table-striped table-hover">
        <thead class="thead-light">
          <tr>
            <th>#</th>
            <th>Nombre</th>
            <th class="d-none d-md-table-cell">Descripción</th>
            <th class="text-right">Precio</th>
            <th class="text-center">Estado</th>
            <th class="text-center">Stock</th>
            <th class="text-right">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($products as $p)
            <tr>
              <td>{{ $p->id }}</td>
              <td>{{ $p->name }}</td>
              <td class="d-none d-md-table-cell text-muted">{{ Str::limit($p->description, 60) }}</td>
              <td class="text-right">S/ {{ number_format($p->price, 2) }}</td>
              <td class="text-center">
                @if($p->status)
                  <span class="badge badge-success">Activo</span>
                @else
                  <span class="badge badge-secondary">Inactivo</span>
                @endif
              </td>
              <td class="text-right">{{ $p->stock }}</td>
              <td class="text-right">
                <a href="{{ route('products.edit', $p) }}" class="btn btn-warning btn-sm">
                  <i class="fas fa-edit"></i> Editar
                </a>
                <form action="{{ route('products.destroy', $p) }}" method="POST" class="d-inline form-delete">
                  @csrf @method('DELETE')
                  <button type="button" class="btn btn-danger btn-sm btn-delete">
                    <i class="fas fa-trash"></i> Eliminar
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted">Sin resultados</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($products->hasPages())
      {{ $products->links() }}
    @endif

  </div>
</div>
@endsection

@push('scripts')
  @include('products.scripts-delete')
@endpush
