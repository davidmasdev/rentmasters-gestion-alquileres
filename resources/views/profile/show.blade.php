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
    
    <h1 class="fs-1 mb-3">Mi Perfil</h1>

    <ul>
        <li><strong>Nombre:</strong> {{ $user->name }}</li>
        <li><strong>Email:</strong> {{ $user->email }}</li>
        <li><strong>NIF:</strong> {{ $user->NIF }}</li>
        <li><strong>Teléfono:</strong> {{ $user->phone ?? 'No especificado' }}</li>
        <li><strong>Dirección:</strong> {{ $user->address ?? 'No especificada' }}</li>
        <li><strong>País:</strong> {{ $user->country ?? 'No especificado' }}</li>
    </ul>

    <a href="{{ route('profile.edit') }}" class="btn btn-primary mt-3">Editar perfil</a>
</div>
@endsection
