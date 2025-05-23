@extends('layouts.app')

@section('content')
<div class="container">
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
    
    <h1 class="fs-4">Propiedades disponibles</h1>
    <br>

        <!-- Barra de búsqueda y filtros con estilo profesional -->
        <div class="bg-light rounded-3 p-3 mb-4 shadow-sm" style="border: 1px solid #ccc;">
            <form action="{{ route('home.search') }}" method="GET"
                class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center gap-3 mb-0 flex-wrap w-100">
                <!-- Icono de filtro -->
                <span class="d-flex align-items-center justify-content-center mb-2 mb-md-0"
                    style="font-size: 2rem; color: #444; width: 48px; height: 48px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-funnel" viewBox="0 0 16 16">
                        <path d="M1.5 1.5A.5.5 0 0 1 2 1h12a.5.5 0 0 1 .39.812l-4.607 5.758A1.5 1.5 0 0 0 9 9.07V13.5a.5.5 0 0 1-.724.447l-2-1A.5.5 0 0 1 6 12.5V9.07a1.5 1.5 0 0 0-.783-1.5L.61 1.812A.5.5 0 0 1 1.5 1.5z"/>
                    </svg>
                </span>
                
                <!-- Barra de búsqueda -->
                <input 
                    type="text" 
                    name="search" 
                    class="form-control form-control-sm me-0 me-md-3" 
                    placeholder="Buscar por título, dirección..." 
                    value="{{ request('search') }}" 
                    style="max-width: 220px;"
                >
                
                <!-- Precio máximo (slider) -->
                <div class="d-flex flex-column align-items-center me-0 me-md-4" style="min-width: 160px;">
                    <label class="form-label mb-1 fw-semibold" style="font-size: 0.95rem;">Precio Máximo</label>
                    <input 
                        type="range" 
                        min="0" max="500" step="10" 
                        name="max_price" 
                        id="maxPriceSlider"
                        value="{{ request('max_price', 500) }}" 
                        style="width: 120px; accent-color: #0d6efd; background: #343a40;"
                    >
                    <span id="maxPriceValue" style="font-size: 0.9rem; font-weight: 500;">{{ request('max_price', 500) }} €</span>
                </div>
                <!-- Número de habitaciones -->
                <div class="d-flex flex-column align-items-center me-0 me-md-4" style="min-width: 140px;">
                    <label class="form-label mb-1 fw-semibold" style="font-size: 0.95rem;">Habitaciones</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text" style="background: #f8f9fa;">&gt;</span>
                        <input type="number" class="form-control form-control-sm text-center" name="rooms" min="1" max="10" value="{{ request('rooms') }}" style="width: 60px;">
                    </div>
                </div>
                <!-- Número de baños -->
                <div class="d-flex flex-column align-items-center me-0 me-md-4" style="min-width: 140px;">
                    <label class="form-label mb-1 fw-semibold" style="font-size: 0.95rem;">Baños</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text" style="background: #f8f9fa;">&gt;</span>
                        <input type="number" class="form-control form-control-sm text-center" name="bathrooms" min="1" max="10" value="{{ request('bathrooms') }}" style="width: 60px;">
                    </div>
                </div>

                <!-- Ordenar por (más relevante) -->
                <div class="d-flex align-items-center ms-0 ms-md-4">
                    <span class="me-2" style="font-size: 1.2rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-filter" viewBox="0 0 16 16">
                            <path d="M6 10.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5zm-2-3a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zm-2-3A.5.5 0 0 1 2.5 4h11a.5.5 0 0 1 0 1h-11A.5.5 0 0 1 2 4.5z"/>
                        </svg>
                    </span>
                    <select name="order_by" class="form-select form-select-sm" style="width: auto; min-width: 140px;">
                        <option value="relevance" {{ request('order_by') == 'relevance' ? 'selected' : '' }}>Más relevante</option>
                        <option value="price_asc" {{ request('order_by') == 'price_asc' ? 'selected' : '' }}>Precio: Menor a mayor</option>
                        <option value="price_desc" {{ request('order_by') == 'price_desc' ? 'selected' : '' }}>Precio: Mayor a menor</option>
                    </select>
                </div>

                <!-- Botón de filtrar -->
                <button type="submit" class="btn btn-primary ms-0 ms-md-2 px-4 py-2 fw-semibold mt-2 mt-md-0">Filtrar</button>
            </form>
        </div>

        <script>
            // Actualiza el valor del slider en tiempo real
            document.addEventListener('DOMContentLoaded', function() {
                const slider = document.getElementById('maxPriceSlider');
                const value = document.getElementById('maxPriceValue');
                if(slider && value) {
                    slider.addEventListener('input', function() {
                        value.textContent = slider.value + ' €';
                    });
                }
            });
        </script>

        @if($properties->isEmpty())
            <p>No se encontraron propiedades disponibles.</p>
        @else
            <div class="row">
                @foreach($properties as $property)
                    @php
                        $imageUrl = asset('placeholder.png'); // default placeholder
                        if (is_array($property->images) && count($property->images) && $property->images[0]) {
                            $imageUrl = asset('storage/properties/' . $property->images[0]);
                        }
                    @endphp

                    <div class="col-md-4 mb-4">
                        <a href="{{ url('properties', $property->id) }}" class="text-decoration-none text-dark">
                            <div class="card mb-4 shadow-sm h-100">
                                <img 
                                    src="{{ $imageUrl }}" 
                                    class="card-img-top" 
                                    alt="Imagen de {{ $property->title }}">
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
                @endforeach

                <div class="d-flex justify-content-center mt-4">
                    {{ $properties->withQueryString()->links() }}
                </div>

            </div>
        @endif
    <br>
</div>
@endsection
