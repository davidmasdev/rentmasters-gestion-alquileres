@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="fs-4">Propiedades disponibles</h1>
    <br>
    <div class="row">
        @foreach($properties as $property)
            @php
                $images = json_decode($property->images, true);
                $firstImage = is_array($images) && count($images) > 0 ? $images[0] : null;
            @endphp

            @if($firstImage)
                <div class="col-md-4">
                    <a href="{{ route('properties.index', $property->id) }}" class="text-decoration-none text-dark">
                        <div class="card mb-4 shadow-sm h-100">
                            <img src="{{ asset('storage/' . $firstImage) }}" class="card-img-top" alt="Imagen de {{ $property->title }}">
                            <div class="card-body">
                                <h5 class="card-title">{{ $property->title }}</h5>
                                <p class="card-text">
                                    <strong>Dirección:</strong> {{ $property->address }}<br>
                                    <strong>Precio por noche:</strong> {{ $property->price }} €
                                </p>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
        @endforeach
    </div>
    <br>
</div>
@endsection
