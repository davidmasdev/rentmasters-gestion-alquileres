@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Properties</h1>
    <a href="{{ route('properties.create') }}" class="btn btn-primary">Add New Property</a>

    <table class="table">
        <thead>
            <tr>
                <th><a href="{{ route('properties.index', ['sortBy' => 'title', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}">Title</a></th>
                <th><a href="{{ route('properties.index', ['sortBy' => 'price', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}">Price</a></th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($properties as $property)
            <tr>
                <td>{{ $property->title }}</td>
                <td>${{ number_format($property->price, 2) }}</td>
                <td>
                    <a href="{{ route('properties.edit', $property) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('properties.destroy', $property) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $properties->links() }}
</div>
@endsection