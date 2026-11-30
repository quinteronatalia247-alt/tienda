@php
    $producto = $producto ?? null;
@endphp

@if ($errors->any())
    <div class="alert alert-danger border-0 rounded-4" role="alert">
        <p class="fw-semibold mb-2">Revisa estos datos antes de guardar:</p>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label for="nombre" class="form-label fw-medium">Nombre</label>
    <input
        type="text"
        name="nombre"
        id="nombre"
        value="{{ old('nombre', $producto->nombre ?? '') }}"
        class="form-control form-control-lg @error('nombre') is-invalid @enderror"
        maxlength="255"
        required
        autofocus
    >
    @error('nombre')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row g-3">
    <div class="col-md-6">
        <label for="precio" class="form-label fw-medium">Precio</label>
        <div class="input-group input-group-lg has-validation">
            <span class="input-group-text">$</span>
            <input
                type="text"
                name="precio"
                id="precio"
                inputmode="decimal"
                value="{{ old('precio', $producto->precio ?? '') }}"
                class="form-control @error('precio') is-invalid @enderror"
                required
            >
            @error('precio')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <label for="stock" class="form-label fw-medium">Stock</label>
        <input
            type="number"
            name="stock"
            id="stock"
            value="{{ old('stock', $producto->stock ?? '') }}"
            class="form-control form-control-lg @error('stock') is-invalid @enderror"
            min="0"
            step="1"
            required
        >
        @error('stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-4 mt-3">
    <label for="descripcion" class="form-label fw-medium">Descripción</label>
    <textarea
        name="descripcion"
        id="descripcion"
        rows="4"
        class="form-control @error('descripcion') is-invalid @enderror"
        maxlength="5000"
    >{{ old('descripcion', $producto->descripcion ?? '') }}</textarea>
    @error('descripcion')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex flex-wrap gap-2">
    <button type="submit" class="btn btn-store btn-lg rounded-pill px-4">{{ $submitLabel }}</button>
    <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary btn-lg rounded-pill px-4">Cancelar</a>
</div>
