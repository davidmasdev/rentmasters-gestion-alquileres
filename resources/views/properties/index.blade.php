@extends('layouts.app')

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

@section('content')
<div class="container">
    <h1 class="fs-1 mb-3">Propiedades</h1>
    <a href="{{ route('properties.create') }}" class="btn btn-primary mb-3">Añadir nueva propiedad</a>

    {{-- Selector de ordenación --}}
    <form method="GET" action="{{ route('properties.index') }}" class="mb-3 d-flex align-items-center">
        <label for="sortBy" class="me-2">Ordenar por:</label>
        <select name="sortBy" id="sortBy" class="form-select me-2" onchange="this.form.submit()">
            <option value="address" {{ request('sortBy', 'address') == 'address' ? 'selected' : '' }}>Dirección</option>
            <option value="price" {{ request('sortBy') == 'price' ? 'selected' : '' }}>Precio</option>
            <option value="rooms" {{ request('sortBy') == 'rooms' ? 'selected' : '' }}>Habitaciones</option>
            <option value="available" {{ request('sortBy') == 'available' ? 'selected' : '' }}>Disponible</option>
        </select>
        
        {{-- Alternar dirección --}}
        <input type="hidden" name="direction" value="{{ $sortDirection === 'asc' ? 'desc' : 'asc' }}">
            <button type="submit" class="btn btn-primary">
                Cambiar orden ({{ $sortDirection === 'asc' ? 'Ascendente' : 'Descendente' }})
            </button>
        </form>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Título</th>
                <th>Descripción</th>
                <th>Dirección</th>
                <th>Precio (€)</th>
                <th>Metros (m²)</th>
                <th>Habitaciones</th>
                <th>Baños</th>
                <th>Disponible</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($properties as $property)
            <tr>
                <td>{{ $property->title }}</td>
                <td>{{ $property->description }}</td>
                <td>{{ $property->address }}</td>
                <td>{{ number_format($property->price, 2) }} €</td>
                <td>{{ number_format($property->meters, 1) }}</td>
                <td>{{ $property->rooms }}</td>
                <td>{{ $property->bathrooms }}</td>
                <td>{{ $property->available ? 'Sí' : 'No' }}</td>
                <td>
                    <a href="{{ route('properties.show', $property) }}" class="btn btn-primary btn-sm">Ver</a>
                    <a href="{{ route('properties.edit', $property) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('properties.destroy', $property) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-6">
        @if ($properties->hasPages())
            <nav role="navigation" aria-label="Pagination Navigation" class="flex justify-between">
                <div>
                    @if ($properties->onFirstPage())
                        <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-default rounded-md">
                            {!! __('pagination.previous') !!}
                        </span>
                    @else
                        <a href="{{ $properties->appends(request()->except('page'))->previousPageUrl() }}" rel="prev" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:text-gray-500 hover:bg-gray-50">
                            {!! __('pagination.previous') !!}
                        </a>
                    @endif
                </div>

                <div class="hidden md:flex sm:flex-1 sm:items-center sm:justify-center">
                    <div>
                        <span class="relative z-0 inline-flex shadow-sm rounded-md">
                            {{-- Pagination Elements --}}
                            @for ($i = 1; $i <= $properties->lastPage(); $i++)
                                @if ($i == $properties->currentPage())
                                    <span aria-current="page">
                                        <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-500 border border-gray-300 cursor-default">{{ $i }}</span>
                                    </span>
                                @else
                                    <a href="{{ $properties->appends(request()->except('page'))->url($i) }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50">
                                        {{ $i }}
                                    </a>
                                @endif
                            @endfor
                        </span>
                    </div>
                </div>

                <div>
                    @if ($properties->hasMorePages())
                        <a href="{{ $properties->appends(request()->except('page'))->nextPageUrl() }}" rel="next" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:text-gray-500 hover:bg-gray-50">
                            {!! __('pagination.next') !!}
                        </a>
                    @else
                        <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-default rounded-md">
                            {!! __('pagination.next') !!}
                        </span>
                    @endif
                </div>
            </nav>
        @endif
    </div>
</div>
@endsection