@php
  $name  = old('name', $seller->name ?? '');
  $doc   = old('document', $seller->document ?? '');
  $phone = old('phone', $seller->phone ?? '');
  $email = old('email', $seller->email ?? '');
  $stat  = old('status', isset($seller) ? (int)($seller->status ?? 0) : 1);
@endphp

<div class="form-group">
  <label for="name">Nombre <span class="text-danger">*</span></label>
  <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ $name }}">
  @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="form-row">
  <div class="form-group col-md-4">
    <label for="document">Documento</label>
    <input type="text" name="document" id="document" class="form-control @error('document') is-invalid @enderror" value="{{ $doc }}">
    @error('document') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>
  <div class="form-group col-md-4">
    <label for="phone">Teléfono</label>
    <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ $phone }}">
    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>
  <div class="form-group col-md-4">
    <label for="email">Correo</label>
    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ $email }}">
    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>
</div>

<input type="hidden" name="status" value="0">
<div class="custom-control custom-switch mb-3">
  <input type="checkbox" class="custom-control-input" id="status" name="status" value="1" {{ $stat ? 'checked' : '' }}>
  <label class="custom-control-label" for="status">Activo</label>
</div>
