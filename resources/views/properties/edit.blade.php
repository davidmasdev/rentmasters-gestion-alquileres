@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="fs-5 mb-3">Editar propiedad</h1>
    <form action="{{ route('properties.update', $property) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label for="title" class="form-label">Título</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title', $property->title) }}" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Descripción</label>
            <textarea class="form-control @error('description') is-invalid @enderror" name="description" required>{{ old('description', $property->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Dirección</label>
            <input type="text" class="form-control @error('address') is-invalid @enderror" name="address" value="{{ old('address', $property->address) }}" required>
            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Precio</label>
            <input type="number" step="any" class="form-control @error('price') is-invalid @enderror" name="price" value="{{ old('price', $property->price) }}" required>
            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="meters" class="form-label">Metros</label>
            <input type="number" step="any" class="form-control @error('meters') is-invalid @enderror" name="meters" value="{{ old('meters', $property->meters) }}" required>
            @error('meters') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="rooms" class="form-label">Habitaciones</label>
            <input type="number" class="form-control @error('rooms') is-invalid @enderror" name="rooms" value="{{ old('rooms', $property->rooms) }}" required>
            @error('rooms') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="bathrooms" class="form-label">Baños</label>
            <input type="number" class="form-control @error('bathrooms') is-invalid @enderror" name="bathrooms" value="{{ old('bathrooms', $property->bathrooms) }}" required>
            @error('bathrooms') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="available" class="form-label">Disponible</label>
            <select class="form-control @error('available') is-invalid @enderror" name="available">
                <option value="1" {{ old('available', $property->available) == '1' ? 'selected' : '' }}>Sí</option>
                <option value="0" {{ old('available', $property->available) == '0' ? 'selected' : '' }}>No</option>
            </select>
            @error('available') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <label for="images">Imágenes de la propiedad:</label>
        <input type="file" name="images[]" multiple>
        
        <button type="submit" class="btn btn-success w-100 mt-2">Actualizar</button>
        <button type="button" class="btn btn-secondary w-100 mt-2 mb-4" onclick="history.back()">Cancelar</button>
    </form>
</div>
@endsection