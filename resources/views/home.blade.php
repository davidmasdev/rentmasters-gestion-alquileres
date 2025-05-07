@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Propiedades disponibles</h1>

    <div class="row">
        @foreach($properties as $property)
            <div class="col-md-4">
                <div class="card mb-4 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $property->title }}</h5>
                        <p class="card-text">
                            <strong>Dirección:</strong> {{ $property->address }}<br>
                            <strong>Precio por noche:</strong> {{ $property->price }} €
                        </p>
                        {{-- Puedes agregar un botón para ver más detalles --}}
                        <a href="{{ route('properties.show', $property->id) }}" class="btn btn-primary">Ver más</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
