@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Perfil de Usuario</h1>

    <div class="card">
        <div class="card-body">
            <p><strong>Nombre:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>NIF:</strong> {{ $user->NIF }}</p>
            <p><strong>Teléfono:</strong> {{ $user->phone ?? 'No especificado' }}</p>
            <p><strong>Dirección:</strong> {{ $user->address ?? 'No especificado' }}</p>
            <p><strong>País:</strong> {{ $user->country ?? 'No especificado' }}</p>

            <p><strong>Roles:</strong>
                @if(!empty($user->roles))
                    <ul>
                        @foreach (json_decode($user->roles, true) as $roleId)
                            <li>ID de Rol: {{ $roleId }}</li>
                        @endforeach
                    </ul>
                @else
                    No tiene roles asignados.
                @endif
            </p>
        </div>
    </div>
</div>
@endsection
