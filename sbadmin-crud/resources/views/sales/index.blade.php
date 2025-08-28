@extends('layouts.sbadmin')
@section('title','Ventas') @section('page-title','Ventas')
@section('content')
@include('layouts.partials.alerts')

<div class="card shadow mb-4">
  <div class="card-header py-3 d-flex justify-content-between align-items-center">
    <h6 class="m-0 font-weight-bold text-primary">Listado</h6>
    <a href="{{ route('sales.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Nueva venta</a>
  </div>
  <div class="card-body">
    <form class="form-inline mb-3" method="GET" action="{{ route('sales.index') }}">
      <div class="input-group">
        <input type="text" name="q" class="form-control" placeholder="Buscar por cliente o vendedor..." value="{{ $q }}">
        <div class="input-group-append">
          <button class="btn btn-outline-primary" type="submit"><i class="fas fa-search"></i></button>
        </div>
      </div>
    </form>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead class="thead-light">
          <tr>
            <th>#</th>
            <th>Fecha</th>
            <th>Cliente</th>
            <th>Vendedor</th>
            <th class="text-right">Subtotal</th>
            <th class="text-right">IGV</th>
            <th class="text-right">Total</th>
            <th class="text-center">Estado</th>
            <th class="text-right">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($sales as $s)
            <tr>
              <td>{{ $s->id }}</td>
              <td>{{ $s->issued_at->format('Y-m-d H:i') }}</td>
              <td>{{ $s->customer->name }}</td>
              <td>{{ $s->seller->name }}</td>
              <td class="text-right">S/ {{ number_format($s->subtotal,2) }}</td>
              <td class="text-right">S/ {{ number_format($s->tax,2) }}</td>
              <td class="text-right font-weight-bold">S/ {{ number_format($s->total,2) }}</td>
              <td class="text-center">
                @if($s->status === 'emitida')
                  <span class="badge badge-success">Emitida</span>
                @else
                  <span class="badge badge-secondary">Anulada</span>
                @endif
              </td>
              <td class="text-right">
                @if($s->status === 'emitida')
                  <form action="{{ route('sales.destroy',$s) }}" method="POST" class="d-inline form-delete">
                    @csrf @method('DELETE')
                    <button type="button" class="btn btn-outline-danger btn-sm btn-delete"><i class="fas fa-ban"></i> Anular</button>
                  </form>
                @else
                  <button class="btn btn-light btn-sm" disabled><i class="fas fa-ban"></i> Anulada</button>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="9" class="text-center text-muted">Sin resultados</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    {{ $sales->links() }}
  </div>
</div>
@endsection
@push('scripts')
  @include('partials.scripts-delete')
@endpush
