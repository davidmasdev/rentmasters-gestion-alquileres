@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="fs-5 mb-3">Editar usuario</h1>

    <form action="{{ route('users.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')


        <div class="mb-3">
            <label for="name" class="form-label">Nombre</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="NIF" class="form-label">NIF</label>
            <input type="text" name="NIF" class="form-control" value="{{ old('NIF', $user->NIF) }}" required>
            @error('NIF') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Teléfono</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required>
            @error('phone') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Dirección</label>
            <input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}" required>
            @error('address') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="country" class="form-label">País</label>
            <input type="text" name="country" class="form-control" value="{{ old('country', $user->country) }}" required>
            @error('country') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Nueva contraseña <small class="text-muted">(dejar en blanco para conservar la actual)</small></label>
            <input type="password" name="password" class="form-control">
            @error('password') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
    <label class="form-label">Roles</label>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="role[]" value="1" id="role_admin"
               {{ isset($user) && in_array(1, json_decode($user->role)) ? 'checked' : '' }}>
        <label class="form-check-label" for="role_admin">Admin</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="role[]" value="2" id="role_owner"
               {{ isset($user) && in_array(2, json_decode($user->role)) ? 'checked' : '' }}>
        <label class="form-check-label" for="role_owner">Propietario</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="role[]" value="3" id="role_client"
               {{ isset($user) && in_array(3, json_decode($user->role)) ? 'checked' : '' }}>
        <label class="form-check-label" for="role_client">Cliente</label>
    </div>
    @error('role') <div class="text-danger">{{ $message }}</div> @enderror
</div>


        <button type="submit" class="btn btn-success w-100 mt-2">Actualizar</button>
        <button type="button" class="btn btn-secondary w-100 mt-2 mb-4" onclick="history.back()">Cancelar</button>
    </form>
</div>
@endsection
