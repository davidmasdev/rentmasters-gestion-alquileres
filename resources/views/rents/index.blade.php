@extends('layouts.app')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@section('content')
<div class="container">
    <h1>Rents</h1>
    <a href="{{ route('rents.create') }}" class="btn btn-primary mb-3">New rent</a>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Entry Date</th>
                <th>Exit Date</th>
                <th>Number of days</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rents as $rent)
            <tr>
<<<<<<< HEAD
                <td>{{ $rent->property_id }}</td>
                <td>{{ $rent->entryDate }}</td>
                <td>{{ $rent->exitDate }}</td>
                <td>{{ $rent->days }}</td>
=======
                <td>{{ $rent->id }}</td>
                <td>{{ $rent->entryDate }}</td>
                <td>{{ $rent->exitDate }}</td>
                <td>{{ number_format($rent->days) }}</td>
>>>>>>> 32ed0b0bc972c143425dfb572d835b9d962fecd4
                <td>
                    <a href="{{ route('rents.show', $rent) }}" class="btn btn-warning btn-sm">Show</a>
                    <a href="{{ route('rents.edit', $rent) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('rents.destroy', $rent) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-6">
        @if ($rents->hasPages())
            <nav role="navigation" aria-label="Pagination Navigation" class="flex justify-between">
                <div>
                    @if ($rents->onFirstPage())
                        <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-default rounded-md">
                            {!! __('pagination.previous') !!}
                        </span>
                    @else
                        <a href="{{ $rents->appends(request()->except('page'))->previousPageUrl() }}" rel="prev" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:text-gray-500 hover:bg-gray-50">
                            {!! __('pagination.previous') !!}
                        </a>
                    @endif
                </div>

                <div class="hidden md:flex sm:flex-1 sm:items-center sm:justify-center">
                    <div>
                        <span class="relative z-0 inline-flex shadow-sm rounded-md">
                            {{-- Pagination Elements --}}
                            @for ($i = 1; $i <= $rents->lastPage(); $i++)
                                @if ($i == $rents->currentPage())
                                    <span aria-current="page">
                                        <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-500 border border-gray-300 cursor-default">{{ $i }}</span>
                                    </span>
                                @else
                                    <a href="{{ $rents->appends(request()->except('page'))->url($i) }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50">
                                        {{ $i }}
                                    </a>
                                @endif
                            @endfor
                        </span>
                    </div>
                </div>

                <div>
                    @if ($rents->hasMorePages())
                        <a href="{{ $rents->appends(request()->except('page'))->nextPageUrl() }}" rel="next" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:text-gray-500 hover:bg-gray-50">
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