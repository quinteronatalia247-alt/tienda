@extends('layouts.app')

@section('title', 'Productos')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <p class="text-uppercase text-secondary fw-semibold small mb-1">Inventario</p>
            <h1 class="h2 fw-bold mb-1">Productos</h1>
            <p class="text-secondary mb-0">Registra, actualiza y elimina el catálogo de la tienda.</p>
        </div>
        <a href="{{ route('productos.create') }}" class="btn btn-store rounded-pill px-4">
            <i class="bi bi-plus-lg me-1"></i> Registrar producto
        </a>
    </div>

    <section class="page-card p-3 p-md-4">
        @if ($productos->isEmpty())
            <div class="text-center py-5">
                <div class="brand-mark mx-auto mb-3" style="width: 3.5rem; height: 3.5rem;">
                    <i class="bi bi-box-seam fs-4"></i>
                </div>
                <h2 class="h5 fw-semibold">Todavía no hay productos</h2>
                <p class="text-secondary mb-4">Agrega el primero para empezar a gestionar el inventario.</p>
                <a href="{{ route('productos.create') }}" class="btn btn-store rounded-pill px-4">Registrar producto</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr class="text-secondary small text-uppercase">
                            <th scope="col">Nombre</th>
                            <th scope="col">Precio</th>
                            <th scope="col">Stock</th>
                            <th scope="col">Descripción</th>
                            <th scope="col" class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($productos as $producto)
                            <tr>
                                <td class="fw-semibold">{{ $producto->nombre }}</td>
                                <td>${{ number_format((float) $producto->precio, 2) }}</td>
                                <td>
                                    @if ($producto->stock === 0)
                                        <span class="badge text-bg-danger rounded-pill">Agotado</span>
                                    @elseif ($producto->stock <= 5)
                                        <span class="badge text-bg-warning rounded-pill">{{ $producto->stock }} · bajo</span>
                                    @else
                                        <span class="badge text-bg-success rounded-pill">{{ $producto->stock }}</span>
                                    @endif
                                </td>
                                <td class="text-secondary">{{ $producto->descripcion ? Str::limit($producto->descripcion, 72) : '—' }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('productos.edit', $producto) }}" class="btn btn-outline-secondary btn-sm rounded-pill">
                                        <i class="bi bi-pencil"></i> Editar
                                    </a>
                                    <button
                                        type="button"
                                        class="btn btn-outline-danger btn-sm rounded-pill"
                                        data-bs-toggle="modal"
                                        data-bs-target="#confirmDeleteModal"
                                        data-action="{{ route('productos.destroy', $producto) }}"
                                        data-name="{{ $producto->nombre }}"
                                    >
                                        <i class="bi bi-trash"></i> Eliminar
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($productos->hasPages())
                <div class="mt-3">
                    {{ $productos->links() }}
                </div>
            @endif
        @endif
    </section>

    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h2 class="modal-title h5 fw-semibold" id="confirmDeleteLabel">Confirmar eliminación</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <form method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p class="mb-0">¿Seguro que deseas eliminar <strong data-product-name></strong>? Esta acción no se puede deshacer.</p>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger rounded-pill">Eliminar producto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        const confirmDeleteModal = document.getElementById('confirmDeleteModal');

        confirmDeleteModal.addEventListener('show.bs.modal', (event) => {
            const trigger = event.relatedTarget;
            const form = confirmDeleteModal.querySelector('form');
            const name = confirmDeleteModal.querySelector('[data-product-name]');

            form.action = trigger.getAttribute('data-action');
            name.textContent = trigger.getAttribute('data-name');
        });
    </script>
@endpush

