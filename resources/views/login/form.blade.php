<!-- filepath: /home/david/College/dss/DSS-G03E03-ProyectoRentMasters/resources/views/auth/login.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center vh-100">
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
    
    <div class="card shadow-sm" style="width: 400px;">
        <div class="card-body">
            <style>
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

            <div class="logo-container">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('logo.png') }}" alt="Logo" style="height: 80px; width: 160px; border-radius: 8px; margin: auto;">
                </a>
            </div>
            <h3 class="text-center mb-4">Iniciar sesión</h3>
            <form action="{{ url('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Correo electrónico</label>
                    <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="e-mail" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="contraseña" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Continuar</button>
                </div>
            </form>
            <div class="text-center mt-3">
                <p>¿Aún no tienes cuenta?</p>
                <a href="{{ url('registry') }}" class="btn btn-outline-secondary">Registrarse</a>
            </div>
        </div>
    </div>
</div>
@endsection