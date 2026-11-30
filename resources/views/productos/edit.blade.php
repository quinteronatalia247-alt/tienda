@extends('layouts.app')

@section('title', 'Editar '.$producto->nombre)

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <p class="text-uppercase text-secondary fw-semibold small mb-1">Catálogo</p>
            <h1 class="h2 fw-bold mb-1">Editar producto</h1>
            <p class="text-secondary mb-4">{{ $producto->nombre }}</p>

            <section class="page-card p-4 p-md-5">
                <form method="POST" action="{{ route('productos.update', $producto) }}" novalidate>
                    @csrf
                    @method('PUT')
                    @include('productos._form', ['producto' => $producto, 'submitLabel' => 'Guardar cambios'])
                </form>
            </section>
        </div>
    </div>
@endsection
