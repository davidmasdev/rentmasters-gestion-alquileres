@extends('layouts.app')

@section('content')
<style>
    .form-container {
        max-width: 480px;
        margin: 4rem auto;
        padding: 2rem;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }

    .logo-container {
        text-align: center;
        margin-bottom: 1.5rem;
    }

    .logo-container img {
        height: 80px;
        cursor: pointer;
        transition: transform 0.2s ease;
    }

    .logo-container img:hover {
        transform: scale(1.05);
    }
</style>

<div class="container">
    <div class="form-container">
    <div class="logo-container">
        <a href="{{ url('/') }}">
            <div style="height: 80px; width: 160px; background-color: #007bff; border-radius: 8px; margin: auto;">
                <p class="text-white text-center m-0 pt-3">Logo</p>
            </div>
        </a>
    </div>


        <h3 class="text-center mb-4">Registro de Usuario</h3>

        @if(session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('registry.store') }}">
            @csrf

            <div class="mb-3">
                <label for="email">Correo electrónico</label>
                <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
                @error('email') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="password">Contraseña</label>
                <input type="password" name="password" class="form-control" required>
                @error('password') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation">Confirmar Contraseña</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="phone">Teléfono</label>
                <input type="text" name="phone" class="form-control" required value="{{ old('phone') }}">
                @error('phone') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="name">Nombre completo</label>
                <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
                @error('name') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="address">Dirección</label>
                <input type="text" name="address" class="form-control" required value="{{ old('address') }}">
                @error('address') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="country">País</label>
                <input type="text" name="country" class="form-control" required value="{{ old('country') }}">
                @error('country') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="NIF">DNI/NIE</label>
                <input type="text" name="NIF" class="form-control" required value="{{ old('NIF') }}">
                @error('NIF') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="roles">¿Qué eres?</label>
                <select name="roles[]" class="form-control" required>
                    <option value="" disabled selected>Seleccionar rol</option>
                    <option value="2" {{ old('roles.0') == 2 ? 'selected' : '' }}>Owner</option>
                    <option value="3" {{ old('roles.0') == 3 ? 'selected' : '' }}>Client</option>
                </select>
                @error('roles') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">Registrarse</button>
        </form>
    </div>
</div>
@endsection
