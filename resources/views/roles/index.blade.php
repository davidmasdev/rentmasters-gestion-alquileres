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

        <h1 class="fs-1 mb-3">Lista de roles</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="mb-3">
            <a href="{{ route('roles.index', ['order' => $sortOrder === 'asc' ? 'desc' : 'asc']) }}" class="btn btn-primary">
                Ordenar por Nombre ({{ $sortOrder === 'asc' ? 'Ascendente' : 'Descendente' }})
            </a>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($roles as $role)
                    <tr>
                        <td>{{ $role->id }}</td>
                        <td>{{ $role->name }}</td>
                        <td>
                            <form action="{{ route('roles.destroy', $role->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Mostrar la paginación -->
        <div class="d-flex justify-content-center">
            {{ $roles->appends(['order' => $sortOrder])->links() }}
        </div>
    </div>
@endsection
