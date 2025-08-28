@extends('layouts.sbadmin')
@section('title', 'Nueva venta') @section('page-title', 'Nueva venta')
@section('content')
    @include('layouts.partials.alerts')
    <form action="{{ route('sales.store') }}" method="POST" id="sale-form" novalidate>
        @csrf
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Datos de la venta</h6>
            </div>
            <div class="card-body">
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="seller_id">Vendedor <span class="text-danger">*</span></label>
                        <select name="seller_id" id="seller_id"
                            class="form-control @error('seller_id') is-invalid @enderror" required>
                            <option value="">-- Seleccione --</option>
                            @foreach ($sellers as $s)
                                <option value="{{ $s->id }}" {{ old('seller_id') == $s->id ? 'selected' : '' }}>
                                    {{ $s->name }}</option>
                            @endforeach
                        </select>
                        @error('seller_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-4">
                        <label for="customer_id">Cliente <span class="text-danger">*</span></label>
                        <select name="customer_id" id="customer_id"
                            class="form-control @error('customer_id') is-invalid @enderror" required>
                            <option value="">-- Seleccione --</option>
                            @foreach ($customers as $c)
                                <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->name }}</option>
                            @endforeach
                        </select>
                        @error('customer_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-4">
                        <label for="issued_at">Fecha y hora</label>
                        <input type="datetime-local" name="issued_at" id="issued_at"
                            class="form-control @error('issued_at') is-invalid @enderror"
                            value="{{ old('issued_at', $default_issued_at) }}">
                        @error('issued_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="payment_method">Medio de pago</label>
                        <select name="payment_method" id="payment_method" class="form-control">
                            <option value="">-- Seleccione --</option>
                            <option value="Efectivo" {{ old('payment_method') == 'Efectivo' ? 'selected' : '' }}>Efectivo
                            </option>
                            <option value="Tarjeta" {{ old('payment_method') == 'Tarjeta' ? 'selected' : '' }}>Tarjeta</option>
                            <option value="Transferencia" {{ old('payment_method') == 'Transferencia' ? 'selected' : '' }}>
                                Transferencia</option>
                        </select>
                    </div>
                    <div class="form-group col-md-8">
                        <label for="notes">Notas</label>
                        <input type="text" name="notes" id="notes" class="form-control"
                            value="{{ old('notes') }}" placeholder="Observaciones...">
                    </div>
                </div>
            </div>
        </div>
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Detalle</h6>
                <button type="button" class="btn btn-outline-primary btn-sm" id="btn-add-item"><i class="fas fa-plus"></i>
                    Agregar ítem</button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm" id="items-table">
                        <thead class="thead-light">
                            <tr>
                                <th style="width:32%">Producto</th>
                                <th style="width:10%">Stock</th>
                                <th style="width:14%">Precio</th>
                                <th style="width:14%">Cantidad</th>
                                <th style="width:14%">Descuento</th>
                                <th style="width:16%" class="text-right">Subtotal</th>
                                <th style="width:10%"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="item-row d-none" data-row-template="true">
                                <td>
                                    <select name="items[__INDEX__][product_id]" class="form-control product-select" disabled required>
                                    <option value="">-- Seleccione --</option>
                                    @foreach($products as $p)
                                        <option value="{{ $p->id }}" data-price="{{ $p->price }}" data-stock="{{ $p->stock }}">
                                        {{ $p->name }}
                                        </option>
                                    @endforeach
                                    </select>
                                </td>
                                <td><span class="badge badge-info stock-badge">0</span></td>
                                <td><input type="number" step="0.01" min="0" class="form-control unit_price"
                                            name="items[__INDEX__][unit_price]" value="0.00" disabled></td>
                                <td><input type="number" min="1" class="form-control quantity"
                                            name="items[__INDEX__][quantity]" value="1" disabled></td>
                                <td><input type="number" step="0.01" min="0" class="form-control discount"
                                            name="items[__INDEX__][discount]" value="0.00" disabled></td>
                                <td class="text-right align-middle subtotal">0.00</td>
                                <td class="text-right align-middle">
                                    <button type="button" class="btn btn-outline-danger btn-sm btn-remove">
                                    <i class="fas fa-times"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="row justify-content-end">
                    <div class="col-md-6">
                        <div class="table-responsive">
                            <table class="table">
                                <tr>
                                    <th>Subtotal</th>
                                    <td class="text-right">S/ <span id="sum-subtotal">0.00</span></td>
                                </tr>
                                <tr>
                                    <th>IGV (18%)</th>
                                    <td class="text-right">S/ <span id="sum-tax">0.00</span></td>
                                </tr>
                                <tr class="font-weight-bold">
                                    <th>Total</th>
                                    <td class="text-right">S/ <span id="sum-total">0.00</span></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-right">
            <button type="submit" class="btn btn-success"><i class="fas fa-check"></i> Registrar venta</button>
            <a href="{{ route('sales.index') }}" class="btn btn-light">Cancelar</a>
        </div>
    </form>
@endsection
@push('scripts')
    <script>
        $(function() {
            const IGV = 0.18;
            function format(n) {
                return (Math.round((n + Number.EPSILON) * 100) / 100).toFixed(2);
            }

            function renumberNames() {
                $('#items-table tbody tr.item-row:not([data-row-template])').each(function(i) {
                    $(this).find('input, select').each(function() {
                        const name = $(this).attr('name');
                        if (!name) return;
                        $(this).attr('name', name.replace(/\[\d+\]/, '[' + i + ']'));
                    });
                });
            }

            function recalcRow($row) {
                const qty = parseFloat($row.find('.quantity').val() || 0);
                const price = parseFloat($row.find('.unit_price').val() || 0);
                const disc = parseFloat($row.find('.discount').val() || 0);
                const sub = (qty * price) - disc;
                $row.find('.subtotal').text(format(Math.max(sub, 0)));
            }

            function recalcTotals() {
                let subtotal = 0;
                $('#items-table tbody tr.item-row:not([data-row-template])').each(function() {
                    subtotal += parseFloat($(this).find('.subtotal').text() || 0);
                });
                const tax = subtotal * IGV;
                const total = subtotal + tax;
                $('#sum-subtotal').text(format(subtotal));
                $('#sum-tax').text(format(tax));
                $('#sum-total').text(format(total));
            }

            function bindRowEvents($row) {
                $row.find('.product-select').on('change', function(){
                const opt   = $(this).find('option:selected');
                const price = parseFloat(opt.data('price') || 0);
                const stock = parseInt(opt.data('stock') || 0, 10);
                $row.find('.unit_price').val(format(price));
                $row.find('.stock-badge').text(stock);
                recalcRow($row); recalcTotals();
            });

            $row.find('.quantity, .unit_price, .discount').on('input', function(){
                recalcRow($row); recalcTotals();
            });

            $row.find('.btn-remove').on('click', function(){
                $row.remove();
                renumberNames(); recalcTotals();
            });
            }

            function addRow(){
                const $tpl = $('#items-table tbody tr[data-row-template=true]').clone()
                            .removeClass('d-none')
                            .removeAttr('data-row-template');

                $tpl.find(':input').prop('disabled', false);
                const idx = $('#items-table tbody tr.item-row:not([data-row-template])').length;
                $tpl.find('input, select').each(function(){
                    const name = $(this).attr('name');
                    if (name) $(this).attr('name', name.replace(/__INDEX__/, idx));
                });

                bindRowEvents($tpl);
                $('#items-table tbody').append($tpl);
            }
            $('#btn-add-item').on('click', function() {
                addRow();
            });
            addRow();
        });
    </script>
@endpush
