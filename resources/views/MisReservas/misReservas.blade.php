@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Mis reservas</h2>

    <div class="row">
        @forelse($reservas as $reserva)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ $reserva->propiedad->image_url ?? 'https://via.placeholder.com/300x200' }}" class="card-img-top" alt="Imagen de la propiedad">

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $reserva->propiedad->name }}</h5>
                        <p class="card-text">{{ $reserva->propiedad->description }}</p>

                        <p class="mb-1"><strong>Fecha de entrada:</strong> {{ \Carbon\Carbon::parse($reserva->entryDate)->format('d/m/Y') }}</p>
                        <p class="mb-1"><strong>Fecha de salida:</strong> {{ \Carbon\Carbon::parse($reserva->exitDate)->format('d/m/Y') }}</p>

                        <p class="mt-auto"><strong>Dirección:</strong> {{ $reserva->propiedad->address }}</p>
                    </div>
                </div>
            </div>
        @empty
            <p>No tienes reservas aún.</p>
        @endforelse
    </div>
</div>
@endsection
