@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="fs-1 mb-4">Mis reservas</h2>

    <div class="row">
        @forelse($reservas as $reserva)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    @php
                        $imageUrl = asset('placeholder.png'); // imagen por defecto
                        if (is_array($reserva->property->images) && count($reserva->property->images) && $reserva->property->images[0]) {
                            $imageUrl = asset('storage/properties/' . $reserva->property->images[0]);
                        }
                    @endphp

                    <img src="{{ $imageUrl }}" class="card-img-top" alt="Imagen de la propiedad">

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $reserva->property->name }}</h5>
                        <p class="card-text">{{ $reserva->property->description }}</p>

                        <p class="mb-1"><strong>Fecha de entrada:</strong> {{ \Carbon\Carbon::parse($reserva->entryDate)->format('d/m/Y') }}</p>
                        <p class="mb-1"><strong>Fecha de salida:</strong> {{ \Carbon\Carbon::parse($reserva->exitDate)->format('d/m/Y') }}</p>

                        <p class="mt-auto"><strong>Dirección:</strong> {{ $reserva->property->address }}</p>
                    </div>
                </div>
            </div>
        @empty
            <p>No tienes reservas aún.</p>
        @endforelse
    </div>
</div>
@endsection
