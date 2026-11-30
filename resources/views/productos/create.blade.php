@extends('layouts.app')

@section('title', 'Registrar producto')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <p class="text-uppercase text-secondary fw-semibold small mb-1">Catálogo</p>
            <h1 class="h2 fw-bold mb-4">Registrar producto</h1>

            <section class="page-card p-4 p-md-5">
                <form method="POST" action="{{ route('productos.store') }}" novalidate>
                    @csrf
                    @include('productos._form', ['submitLabel' => 'Registrar producto'])
                </form>
            </section>
        </div>
    </div>
@endsection
