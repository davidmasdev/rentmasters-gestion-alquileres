@extends('layouts.app')

@section('content')
<div class="container">

    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <h1 class="fs-1 mb-3">Usuarios</h1>
    
    <div class="row mb-3">
        <div class="col-md-6">
            <a href="{{ route('users.create') }}" class="btn btn-primary mb-3">Añadir nuevo usuario</a>
        </div>
        <div class="col-md-6">
            <form action="{{ route('users.index') }}" method="GET" class="d-flex">
                <select name="search_field" class="form-select me-2" style="width: auto;">
                    <option value="name" {{ request('search_field') == 'name' || !request('search_field') ? 'selected' : '' }}>Nombre</option>
                    <option value="email" {{ request('search_field') == 'email' ? 'selected' : '' }}>Email</option>
                </select>
                <input type="text" name="search_term" class="form-control me-2" placeholder="Buscar término" value="{{ request('search_term') }}">
                <button type="submit" class="btn btn-outline-primary">Buscar</button>
                @if(request('search_term'))
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary ms-2">Limpiar</a>
                @endif
            </form>
        </div>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th><a href="{{ route('users.index', ['sortBy' => 'name', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc', 'search_field' => request('search_field'), 'search_term' => request('search_term')]) }}">Nombre</a></th>
                <th>Email</th>
                <th>NIF</th>
                <th>Teléfono</th>
                <th>Dirección</th>
                <th>País</th>
                <th>Contraseña</th>
                <th>Roles</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->NIF }}</td>
                <td>{{ $user->phone }}</td>
                <td>{{ $user->address }}</td>
                <td>{{ $user->country }}</td>
                <td>••••••••</td> <!-- No mostramos la contraseña -->
                <td>
                    @foreach (json_decode($user->role) as $rol)
                        <span class="badge bg-secondary">Role {{ $rol }}</span>
                    @endforeach
                </td>
                <td>
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $users->appends(['search_field' => request('search_field'), 'search_term' => request('search_term'), 'sortBy' => request('sortBy'), 'direction' => request('direction')])->links() }}
</div>
@endsection