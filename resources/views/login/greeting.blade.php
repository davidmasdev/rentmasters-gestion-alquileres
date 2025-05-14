@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h2 class="card-title mb-4">¡Bienvenido, {{ auth()->user()->name }}!</h2>
                    <p class="card-text">Has iniciado sesión correctamente.</p>
                    <a href="/" class="btn btn-primary mt-3">Ir al inicio</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
