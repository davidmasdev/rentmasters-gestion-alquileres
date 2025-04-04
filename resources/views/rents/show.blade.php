@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Rent details</h1>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Entry Date</th>
                <th>Exit Date</th>
                <th>Number of days</th>
                <th>Total price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $rent->id }}</td>
                <td>{{ $rent->entryDate }}</td>
                <td>{{ $rent->exitDate }}</td>
                <td>{{ number_format($rent->days) }}</td>
                <td>{{ number_format($rent->total_price, 2) }}€</td>
                <td>{{ $rent->status }}</td>
                <td>
                    <a href="{{ route('rents.index') }}" class="btn btn-warning btn-sm">Return</a>
                </td>
            </tr>
        </tbody>
    </table>
</div>
@endsection