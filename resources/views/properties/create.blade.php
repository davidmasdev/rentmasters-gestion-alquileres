@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="fs-5 mb-3">Añadir nueva propiedad</h1>
    <form action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-3">
            <label for="title" class="form-label">Título</label>
            <input value="{{ $errors->has('title') ? '' : old('title', $property->title ?? '') }}" type="text" class="form-control @error('title') is-invalid @enderror" name="title" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        
        <div class="mb-3">
            <label for="description" class="form-label">Descripción</label>
            <textarea class="form-control @error('description') is-invalid @enderror" name="description" required>{{ old('description') }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        
        <div class="mb-3">
            <label for="address" class="form-label">Dirección</label>
            <input value="{{ $errors->has('address') ? '' : old('address', $property->address ?? '') }}" type="text" class="form-control @error('address') is-invalid @enderror" name="address" required>
            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        
        <div class="mb-3">
            <label for="price" class="form-label">Precio</label>
            <input value="{{ $errors->has('price') ? '' : old('price', $property->price ?? '') }}" type="number" step="any" class="form-control @error('price') is-invalid @enderror" name="price" required>
            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        
        <div class="mb-3">
            <label for="meters" class="form-label">Metros</label>
            <input value="{{ $errors->has('meters') ? '' : old('meters', $property->meters ?? '') }}" type="number" step="any" class="form-control @error('meters') is-invalid @enderror" name="meters" required>
            @error('meters') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        
        <div class="mb-3">
            <label for="rooms" class="form-label">Habitaciones</label>
            <input value="{{ $errors->has('rooms') ? '' : old('rooms', $property->rooms ?? '') }}" type="number" class="form-control @error('rooms') is-invalid @enderror" name="rooms" required>
            @error('rooms') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        
        <div class="mb-3">
            <label for="bathrooms" class="form-label">Baños</label>
            <input value="{{ $errors->has('bathrooms') ? '' : old('bathrooms', $property->bathrooms ?? '') }}" type="number" class="form-control @error('bathrooms') is-invalid @enderror" name="bathrooms" required>
            @error('bathrooms') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        
        <div class="mb-3">
            <label for="available" class="form-label">Disponible</label>
            <select class="form-control @error('available') is-invalid @enderror" name="available">
                <option value="1" {{ old('available') == '1' ? 'selected' : '' }}>Sí</option>
                <option value="0" {{ old('available') == '0' ? 'selected' : '' }}>No</option>
            </select>
            @error('available') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        
        <label for="images">Imágenes de la propiedad:</label>
        <input type="file" name="images[]" multiple>

        <button type="submit" class="btn btn-success w-100 mt-2">Guardar</button>
        <button type="button" class="btn btn-secondary w-100 mt-2 mb-4" onclick="history.back()">Cancelar</button>
    </form>
</div>
@endsection