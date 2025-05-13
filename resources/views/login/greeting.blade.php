@extends('layouts.app')

@section('title', 'Bienvenido') 

@section('content')
    <div class="flex flex-col items-center justify-center min-h-screen bg-gray-100">
        <div class="bg-white shadow-md rounded-lg p-8 w-full max-w-md">
            <h1 class="text-2xl font-bold text-gray-800 mb-4">Bienvenido, {{ $name }}!</h1>
            <p class="text-gray-600 mb-6">Ya has iniciado sesión.</p>
            <form action="{{ url('logout') }}" method="GET" class="text-center">
                @csrf
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition">
                    Cerrar sesión
                </button>
            </form>
        </div>
    </div>
@endsection