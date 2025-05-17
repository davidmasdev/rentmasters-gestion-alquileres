@extends('layouts.app')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@section('content')
<div class="container">
    <h1 class="h2 mb-5">Your Properties</h1>
    <a href="{{ route('properties.create') }}" class="btn btn-primary mb-3">Add new property</a>

    @if($properties->isEmpty())
        <p>You have not created any properties yet.</p>
    @else
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Address</th>
                    <th>Price (€)</th>
                    <th>Meters (m²)</th>
                    <th>Rooms</th>
                    <th>Bathrooms</th>
                    <th>Available</th>
                    <th>Actions</th>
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
                    <td>{{ $property->available ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('properties.show', $property) }}" class="btn btn-primary btn-sm">View</a>
                        <a href="{{ route('properties.edit', $property) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('properties.destroy', $property) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Pagination (if using paginate() in controller) --}}
        <div class="mt-6">
            @if ($properties instanceof \Illuminate\Pagination\LengthAwarePaginator && $properties->hasPages())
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
    @endif
</div>
@endsection