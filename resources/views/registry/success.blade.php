@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="height: 80vh;">
    <div class="text-center">
        <h2 class="text-success mb-4">¡Registro completado con éxito!</h2>
        <p class="mb-4">Gracias por unirte a nuestra plataforma. Ya puedes comenzar a utilizar tu cuenta.</p>
        <a href="{{ route('users.index') }}" class="btn btn-primary">Ir a la página de inicio de sesión</a>
    </div>
</div>
@endsection
