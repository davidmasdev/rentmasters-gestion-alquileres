@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-6">
        <div class="max-w-2xl mx-auto bg-white shadow-md rounded-lg p-6">
            <h2 class="text-2xl font-bold mb-4">Property Details</h2>

            <div class="mb-4">
                <h3 class="text-lg font-semibold">Title:</h3>
                <p class="text-gray-700">{{ $property->title }}</p>
            </div>

            <div class="mb-4">
                <h3 class="text-lg font-semibold">Description:</h3>
                <p class="text-gray-700">{{ $property->description }}</p>
            </div>

            <div class="mb-4">
                <h3 class="text-lg font-semibold">Address:</h3>
                <p class="text-gray-700">{{ $property->address }}</p>
            </div>

            <div class="mb-4">
                <h3 class="text-lg font-semibold">Price:</h3>
                <p class="text-gray-700">${{ number_format($property->price, 2) }}</p>
            </div>

            <div class="mb-4">
                <h3 class="text-lg font-semibold">Size:</h3>
                <p class="text-gray-700">{{ $property->meters }} m²</p>
            </div>

            <div class="mb-4">
                <h3 class="text-lg font-semibold">Rooms:</h3>
                <p class="text-gray-700">{{ $property->rooms }}</p>
            </div>

            <div class="mb-4">
                <h3 class="text-lg font-semibold">Bathrooms:</h3>
                <p class="text-gray-700">{{ $property->bathrooms }}</p>
            </div>

            <div class="mb-4">
                <h3 class="text-lg font-semibold">Available:</h3>
                <p class="text-gray-700">{{ $property->available ? 'Yes' : 'No' }}</p>
            </div>

            <div class="mb-4">
                <h3 class="text-lg font-semibold">Owner:</h3>
                <p class="text-gray-700">{{ $property->owners->name ?? 'Unknown' }}</p>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('properties.edit', $property) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600">Edit</a>
                <form action="{{ route('properties.destroy', $property) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600" onclick="return confirm('Are you sure you want to delete this property?')">Delete</button>
                </form>
                <a href="{{ route('properties.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Back</a>
            </div>
        </div>
    </div>
@endsection
