@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Property</h1>
    <form action="{{ route('properties.update', $property) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" name="title" value="{{ old('title', $property->title) }}" required>
        </div>
        
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" name="description" required>{{ old('description', $property->description) }}</textarea>
        </div>
        
        <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <input type="text" class="form-control" name="address" value="{{ old('address', $property->address) }}" required>
        </div>
        
        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="number" class="form-control" name="price" value="{{ old('price', $property->price) }}" required>
        </div>
        
        <div class="mb-3">
            <label for="meters" class="form-label">Meters</label>
            <input type="number" class="form-control" name="meters" value="{{ old('meters', $property->meters) }}" required>
        </div>
        
        <div class="mb-3">
            <label for="rooms" class="form-label">Rooms</label>
            <input type="number" class="form-control" name="rooms" value="{{ old('rooms', $property->rooms) }}" required>
        </div>
        
        <div class="mb-3">
            <label for="bathrooms" class="form-label">Bathrooms</label>
            <input type="number" class="form-control" name="bathrooms" value="{{ old('bathrooms', $property->bathrooms) }}" required>
        </div>
        
        <div class="mb-3">
            <label for="available" class="form-label">Available</label>
            <select class="form-control" name="available">
                <option value="1" {{ $property->available ? 'selected' : '' }}>Yes</option>
                <option value="0" {{ !$property->available ? 'selected' : '' }}>No</option>
            </select>
        </div>
        
        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>
@endsection