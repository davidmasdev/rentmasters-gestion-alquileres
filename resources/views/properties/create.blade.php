@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Add New Property</h1>
    <form action="{{ route('properties.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" name="title" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" name="description" required></textarea>
        </div>
        <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <input type="text" class="form-control" name="address" required>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="number" class="form-control" name="price" required>
        </div>
        <div class="mb-3">
            <label for="meters" class="form-label">Meters</label>
            <input type="number" class="form-control" name="meters" required>
        </div>
        <div class="mb-3">
            <label for="rooms" class="form-label">Rooms</label>
            <input type="number" class="form-control" name="rooms" required>
        </div>
        <div class="mb-3">
            <label for="bathrooms" class="form-label">Bathrooms</label>
            <input type="number" class="form-control" name="bathrooms" required>
        </div>
        <div class="mb-3">
            <label for="available" class="form-label">Available</label>
            <select class="form-control" name="available">
                <option value="1">Yes</option>
                <option value="0">No</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Save</button>
    </form>
</div>
@endsection