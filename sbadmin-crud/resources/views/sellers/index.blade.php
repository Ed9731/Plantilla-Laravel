@extends('layouts.sbadmin')
@section('title','Vendedores')
@section('page-title','Vendedores')
@section('content')
@include('layouts.partials.alerts')

<div class="card shadow mb-4">
  <div class="card-header py-3 d-flex justify-content-between align-items-center">
    <h6 class="m-0 font-weight-bold text-primary">Listado</h6>
    <a href="{{ route('sellers.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Nuevo</a>
  </div>

  <div class="card-body">
    <form class="form-inline mb-3" action="{{ route('sellers.index') }}" method="GET">
      <div class="input-group">
        <input type="text" name="q" class="form-control" placeholder="Buscar por nombre/doc/email" value="{{ $q }}">
        <div class="input-group-append">
          <button class="btn btn-outline-primary" type="submit"><i class="fas fa-search"></i></button>
        </div>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-hover">
        <thead class="thead-light">
          <tr>
            <th>#</th><th>Nombre</th><th>Documento</th><th>Email</th><th>Teléfono</th><th class="text-center">Estado</th><th class="text-right">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($sellers as $s)
          <tr>
            <td>{{ $s->id }}</td>
            <td>{{ $s->name }}</td>
            <td>{{ $s->document }}</td>
            <td>{{ $s->email }}</td>
            <td>{{ $s->phone }}</td>
            <td class="text-center">
              {!! $s->status ? '<span class="badge badge-success">Activo</span>' : '<span class="badge badge-secondary">Inactivo</span>' !!}
            </td>
            <td class="text-right">
              <a href="{{ route('sellers.edit',$s) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
              <form action="{{ route('sellers.destroy',$s) }}" method="POST" class="d-inline form-delete">
                @csrf @method('DELETE')
                <button type="button" class="btn btn-danger btn-sm btn-delete"><i class="fas fa-trash"></i></button>
              </form>
            </td>
          </tr>
          @empty
          <tr><td colspan="7" class="text-center text-muted">Sin resultados</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{ $sellers->links() }}
  </div>
</div>
@endsection

@push('scripts')
  @include('partials.scripts-delete')
@endpush
