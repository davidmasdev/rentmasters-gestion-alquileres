@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-semibold">{{ __('Reviews') }}</h2>
            <a href="{{ route('reviews.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
                {{ __('Add Review') }}
            </a>
        </div>

        <div class="flex justify-center">
            <div class="w-full">
                <div class="bg-white shadow-md rounded-lg p-4">
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($reviews->count())
                        <div class="overflow-x-auto">
                            <table class="w-full border-collapse border border-gray-300">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="border border-gray-300 px-4 py-2">Property</th>
                                        <th class="border border-gray-300 px-4 py-2">User</th>
                                        <th class="border border-gray-300 px-4 py-2">Rating</th>
                                        <th class="border border-gray-300 px-4 py-2">Date</th>
                                        <th class="border border-gray-300 px-4 py-2">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reviews as $review)
                                        <tr class="border border-gray-300">
                                            <td class="border border-gray-300 px-4 py-2">{{ $review->property->title ?? 'Unknown Property' }}</td>
                                            <td class="border border-gray-300 px-4 py-2">{{ $review->user->name }}</td>
                                            <td class="border border-gray-300 px-4 py-2">
                                                <div class="flex">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ $i <= $review->rating ? 'text-yellow-500' : 'text-gray-300' }}" viewBox="0 0 20 20" fill="currentColor">
                                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.7 5.24h5.516c.969 0 1.371 1.24.588 1.81l-4.457 3.24 1.7 5.24c.3.921-.755 1.688-1.541 1.119l-4.457-3.24-4.457 3.24c-.786.569-1.841-.198-1.541-1.119l1.7-5.24-4.457-3.24c-.783-.57-.38-1.81.588-1.81h5.516l1.7-5.24z" />
                                                        </svg>
                                                    @endfor
                                                </div>
                                            </td>
                                            <td class="border border-gray-300 px-4 py-2">{{ $review->date->format('M d, Y') }}</td>
                                            <td class="border border-gray-300 px-4 py-2">
                                                <div class="flex space-x-2">
                                                    <a href="{{ route('reviews.show', $review) }}" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">View</a>
                                                    <a href="{{ route('reviews.edit', $review) }}" class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">Edit</a>
                                                    <form action="{{ route('reviews.destroy', $review) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600" onclick="return confirm('Are you sure you want to delete this review?')">Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-6">
                            @if ($reviews->hasPages())
                                <nav role="navigation" aria-label="Pagination Navigation" class="flex justify-between">
                                    <div>
                                        @if ($reviews->onFirstPage())
                                            <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-default rounded-md">
                                                {!! __('pagination.previous') !!}
                                            </span>
                                        @else
                                            <a href="{{ $reviews->previousPageUrl() }}" rel="prev" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:text-gray-500 hover:bg-gray-50">
                                                {!! __('pagination.previous') !!}
                                            </a>
                                        @endif
                                    </div>

                                    <div class="hidden md:flex sm:flex-1 sm:items-center sm:justify-center">
                                        <div>
                                            <span class="relative z-0 inline-flex shadow-sm rounded-md">
                                                {{-- Pagination Elements --}}
                                                @for ($i = 1; $i <= $reviews->lastPage(); $i++)
                                                    @if ($i == $reviews->currentPage())
                                                        <span aria-current="page">
                                                            <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-500 border border-gray-300 cursor-default">{{ $i }}</span>
                                                        </span>
                                                    @else
                                                        <a href="{{ $reviews->url($i) }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50">
                                                            {{ $i }}
                                                        </a>
                                                    @endif
                                                @endfor
                                            </span>
                                        </div>
                                    </div>

                                    <div>
                                        @if ($reviews->hasMorePages())
                                            <a href="{{ $reviews->nextPageUrl() }}" rel="next" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:text-gray-500 hover:bg-gray-50">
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
                    @else
                        <p class="text-center py-4 text-gray-600">No reviews found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection