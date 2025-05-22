<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="/">RentMasters</a>

        @guest
            <a class="nav-link" href="{{ route('login.form') }}">Iniciar sesión</a>
            <a class="nav-link" href="{{ route('registry.form') }}">Registrarse</a>
        @else
            {{-- Común para todos los usuarios logueados --}}
            <a class="nav-link" href="{{ route('profile.show') }}">Perfil</a>

            @if(in_array(1, json_decode(Auth::user()->role ?? '[]'))) {{-- Admin --}}
                <a class="nav-link" href="/users">Usuarios</a>
                <a class="nav-link" href="/properties/create">Publicar Propiedad</a>
                <a class="nav-link" href="/properties">Mis propiedades</a>
                <a class="nav-link" href="/rents">Alquileres</a>
                <a class="nav-link" href="/roles">Roles</a>
                <a class="nav-link" href="/reviews">Reseñas</a>
                <a class="nav-link" href="/mis-reservas">Mis Reservas</a>

            @elseif(in_array(2, json_decode(auth()->user()->role ?? '[]'))) {{-- Propietario --}}
                <a class="nav-link" href="/properties/create">Publicar Propiedad</a>
                <a class="nav-link" href="/my-properties">Mis propiedades</a>
                <a class="nav-link" href="/mis-reservas">Mis Reservas</a>
            @else {{-- Usuario general --}}
                <a class="nav-link" href="/mis-reservas">Mis Reservas</a>
            @endif

            {{-- Cerrar sesión --}}
            <form action="{{ route('logout') }}" method="GET" class="d-inline ms-2">
                @csrf
                <button type="submit" class="btn btn-link nav-link" style="display:inline;">Cerrar sesión</button>
            </form>
        @endguest
    </div>
</nav>
