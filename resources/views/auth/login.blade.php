@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">
            <p class="text-uppercase text-secondary fw-semibold small mb-1">Cuenta</p>
            <h1 class="h2 fw-bold mb-4">Iniciar sesión</h1>

            <section class="page-card p-4 p-md-5">
                <form method="POST" action="{{ route('login.store') }}" novalidate>
                    @csrf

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
                            autofocus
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
                            autocomplete="current-password"
                            required
                        >
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" @checked(old('remember'))>
                        <label class="form-check-label" for="remember">Recordarme</label>
                    </div>

                    <button type="submit" class="btn btn-store btn-lg rounded-pill px-4 w-100">Entrar</button>
                </form>

                <p class="text-secondary text-center mt-4 mb-0">
                    ¿No tienes cuenta?
                    <a href="{{ route('register') }}">Regístrate</a>
                </p>
            </section>
        </div>
    </div>
@endsection
