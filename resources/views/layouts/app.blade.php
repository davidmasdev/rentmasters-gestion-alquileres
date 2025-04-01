<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RentMasters')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    {{-- Barra de navegación superior --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('images/logo.png') }}" alt="RentMasters" width="40"> RentMasters
            </a>
            
            {{-- Menú de usuario --}}
            <div class="ml-auto">
                <a href="#" class="btn btn-outline-secondary">👤 Usuario</a>
        </div>
    </nav>

    {{-- Contenido de la vista --}}
    <div class="container mt-4">
        @yield('content')
    </div>

</body>
</html>
