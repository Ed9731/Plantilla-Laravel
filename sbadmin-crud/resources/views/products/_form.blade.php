@php
  $name  = old('name', $product->name ?? '');
  $desc  = old('description', $product->description ?? '');
  $price = old('price', $product->price ?? '');
  $stock = old('stock', $product->stock ?? 0);
  $stat  = old('status', isset($product) ? (int) ($product->status ?? 0) : 1);
@endphp

<div class="form-group">
  <label for="name">Nombre <span class="text-danger">*</span></label>
  <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
         value="{{ $name }}" placeholder="Ej. Mouse gamer" autofocus>
  @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="form-group">
  <label for="description">Descripción</label>
  <textarea name="description" id="description" rows="3"
            class="form-control @error('description') is-invalid @enderror"
            placeholder="Detalle breve del producto">{{ $desc }}</textarea>
  @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="form-row">
  <div class="form-group col-md-4">
    <label for="price">Precio (S/.) <span class="text-danger">*</span></label>
    <input type="number" name="price" id="price" step="0.01" min="0"
           class="form-control @error('price') is-invalid @enderror"
           value="{{ $price }}" placeholder="0.00">
    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="form-group col-md-4">
    <label for="stock">Stock <span class="text-danger">*</span></label>
    <input type="number" name="stock" id="stock" min="0"
           class="form-control @error('stock') is-invalid @enderror"
           value="{{ $stock }}" placeholder="0">
    @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="form-group col-md-4 d-flex align-items-center">
    <input type="hidden" name="status" value="0">
    <div class="custom-control custom-switch mt-4">
      <input type="checkbox" class="custom-control-input" id="status" name="status" value="1"
             {{ $stat ? 'checked' : '' }}>
      <label class="custom-control-label" for="status">Activo</label>
    </div>
  </div>
</div>
