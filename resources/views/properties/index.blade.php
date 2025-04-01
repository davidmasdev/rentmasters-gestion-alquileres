@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Propiedades</h1>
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
        
        {{-- Input oculto para enviar la dirección actual --}}
        <input type="hidden" name="direction" value="{{ request('direction', 'asc') }}">
        
        {{-- Botón para alternar la dirección de ordenación --}}
        <button type="submit" class="btn btn-secondary" name="toggleDirection" value="1">
            {{ request('direction', 'asc') == 'asc' ? '↑ Ascendente' : '↓ Descendente' }}
        </button>
    </form>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Título</th>
                <th>Descripción</th>
                <th>Dirección</th>
                <th>Precio (€)</th>
                <th>Metros</th>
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
                <td>€{{ number_format($property->price, 2) }}</td>
                <td>{{ number_format($property->meters, 1) }}</td>
                <td>{{ $property->rooms }}</td>
                <td>{{ $property->bathrooms }}</td>
                <td>{{ $property->available ? 'Sí' : 'No' }}</td>
                <td>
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

    {{-- Paginación centrada --}}
    <div class="d-flex justify-content-center">
        {{ $properties->appends(request()->query())->links() }}
    </div>
</div>
@endsection