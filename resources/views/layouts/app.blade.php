<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Productos') · Tienda</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --store-ink: #17241c;
            --store-accent: #0f6e56;
            --store-accent-dark: #0b5341;
            --store-sand: #f4f1eb;
            --store-card: #fffcf8;
        }

        body {
            font-family: Outfit, system-ui, sans-serif;
            color: var(--store-ink);
            background:
                radial-gradient(900px 420px at 100% -10%, rgba(15, 110, 86, 0.16), transparent 55%),
                radial-gradient(700px 380px at -10% 0%, rgba(196, 145, 74, 0.18), transparent 50%),
                var(--store-sand);
            min-height: 100vh;
        }

        .navbar-store {
            background: rgba(255, 252, 248, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(23, 36, 28, 0.08);
        }

        .brand-mark {
            width: 2.25rem;
            height: 2.25rem;
            display: inline-grid;
            place-items: center;
            border-radius: 0.7rem;
            background: var(--store-accent);
            color: #fff;
        }

        .page-card {
            background: var(--store-card);
            border: 1px solid rgba(23, 36, 28, 0.08);
            border-radius: 1.25rem;
            box-shadow: 0 18px 40px rgba(23, 36, 28, 0.06);
        }

        .btn-store {
            --bs-btn-bg: var(--store-accent);
            --bs-btn-border-color: var(--store-accent);
            --bs-btn-hover-bg: var(--store-accent-dark);
            --bs-btn-hover-border-color: var(--store-accent-dark);
            --bs-btn-active-bg: var(--store-accent-dark);
            --bs-btn-active-border-color: var(--store-accent-dark);
            --bs-btn-color: #fff;
            --bs-btn-hover-color: #fff;
        }

        .table > :not(caption) > * > * {
            padding: 0.95rem 0.85rem;
            background: transparent;
        }

        .form-control,
        .form-control:focus {
            border-radius: 0.8rem;
        }

        .form-control:focus {
            border-color: var(--store-accent);
            box-shadow: 0 0 0 0.2rem rgba(15, 110, 86, 0.15);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-store sticky-top">
        <div class="container py-2">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-semibold" href="{{ auth()->check() ? route('productos.index') : route('login') }}">
                <span class="brand-mark"><i class="bi bi-shop"></i></span>
                Tienda
            </a>
            <div class="d-flex align-items-center gap-2">
                @auth
                    <span class="text-secondary small d-none d-md-inline">{{ auth()->user()->name }}</span>
                    <a class="btn btn-store rounded-pill px-3" href="{{ route('productos.create') }}">
                        <i class="bi bi-plus-lg me-1"></i> Nuevo producto
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary rounded-pill px-3">Cerrar sesión</button>
                    </form>
                @else
                    <a class="btn btn-outline-secondary rounded-pill px-3" href="{{ route('login') }}">Iniciar sesión</a>
                    <a class="btn btn-store rounded-pill px-3" href="{{ route('register') }}">Registrarse</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-4 py-md-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>
