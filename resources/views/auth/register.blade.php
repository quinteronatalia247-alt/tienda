@extends('layouts.app')

@section('title', 'Registrarse')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">
            <p class="text-uppercase text-secondary fw-semibold small mb-1">Cuenta</p>
            <h1 class="h2 fw-bold mb-4">Crear cuenta</h1>

            <section class="page-card p-4 p-md-5">
                @if ($errors->any())
                    <div class="alert alert-danger border-0 rounded-4" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.store') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-medium">Nombre</label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name') }}"
                            class="form-control form-control-lg @error('name') is-invalid @enderror"
                            autocomplete="name"
                            maxlength="255"
                            required
                            autofocus
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-medium">Correo electrónico</label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email') }}"
                            class="form-control form-control-lg @error('email') is-invalid @enderror"
                            autocomplete="username"
                            required
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-medium">Contraseña</label>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control form-control-lg @error('password') is-invalid @enderror"
                            autocomplete="new-password"
                            required
                        >
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-medium">Confirmar contraseña</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            class="form-control form-control-lg"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-store btn-lg rounded-pill px-4 w-100">Crear cuenta</button>
                </form>

                <p class="text-secondary text-center mt-4 mb-0">
                    ¿Ya tienes cuenta?
                    <a href="{{ route('login') }}">Inicia sesión</a>
                </p>
            </section>
        </div>
    </div>
@endsection
