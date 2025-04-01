@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-6">
        <div class="max-w-2xl mx-auto bg-white shadow-md rounded-lg p-6">
            <h2 class="text-2xl font-bold mb-4">Review Details</h2>

            <div class="mb-4">
                <h3 class="text-lg font-semibold">Property:</h3>
                <p class="text-gray-700">{{ $review->property->name ?? 'Unknown Property' }}</p>
            </div>

            <div class="mb-4">
                <h3 class="text-lg font-semibold">User:</h3>
                <p class="text-gray-700">{{ $review->user->name }}</p>
            </div>

            <div class="mb-4">
                <h3 class="text-lg font-semibold">Rating:</h3>
                <div class="flex">
                    @for ($i = 1; $i <= 5; $i++)
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ $i <= $review->rating ? 'text-yellow-500' : 'text-gray-300' }}" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.285 3.94a1 1 0 00.95.69h4.151c.969 0 1.371 1.24.588 1.81l-3.357 2.44a1 1 0 00-.364 1.118l1.285 3.94c.3.921-.755 1.688-1.54 1.118l-3.357-2.44a1 1 0 00-1.176 0l-3.357 2.44c-.784.57-1.838-.197-1.54-1.118l1.285-3.94a1 1 0 00-.364-1.118l-3.357-2.44c-.783-.57-.381-1.81.588-1.81h4.151a1 1 0 00.95-.69l1.285-3.94z" />
                        </svg>
                    @endfor
                </div>
            </div>

            <div class="mb-4">
                <h3 class="text-lg font-semibold">Review:</h3>
                <p class="text-gray-700">{{ $review->review }}</p>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('reviews.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Back</a>
                @can('update', $review)
                    <a href="{{ route('reviews.edit', $review) }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Edit</a>
                @endcan
                @can('delete', $review)
                    <form action="{{ route('reviews.destroy', $review) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600" onclick="return confirm('Are you sure you want to delete this review?')">Delete</button>
                    </form>
                @endcan
            </div>
        </div>
    </div>
@endsection
