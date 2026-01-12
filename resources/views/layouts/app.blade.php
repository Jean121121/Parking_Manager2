<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Parking Manager</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('coches.index') }}">Parking Manager</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div id="nav" class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                {{-- 6a --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('coches.advanced') }}">Búsqueda avanzada</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('coches.index') }}">Lista de coches</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('coches.create') }}">Nuevo coche</a>
                </li>
                {{-- 7 --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('coches.search') }}">Buscar</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container">
    @if(session('ok'))
        <div class="alert alert-success">{{ session('ok') }}</div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
