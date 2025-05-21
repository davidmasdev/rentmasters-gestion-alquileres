@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="fs-5 mb-3">Editar Perfil</h1>

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf

        <div class="mb-3">
            <label for="name">Nombre</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}">
        </div>

        <div class="mb-3">
            <label for="phone">Teléfono</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
        </div>

        <div class="mb-3">
            <label for="address">Dirección</label>
            <textarea name="address" class="form-control">{{ old('address', $user->address) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="country">País</label>
            <input type="text" name="country" class="form-control" value="{{ old('country', $user->country) }}">
        </div>

        <button type="submit" class="btn btn-success w-100 mt-2">Guardar</button>
        <button type="button" class="btn btn-secondary w-100 mt-2 mb-4" onclick="history.back()">Cancelar</button>
    </form>
</div>
@endsection