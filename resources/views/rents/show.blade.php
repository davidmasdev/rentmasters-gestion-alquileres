@extends('layouts.app')

@section('content')
<<<<<<< HEAD
    <h1>Detalles del Alquiler</h1>
    <p>ID: {{ $rent->property_id }}</p>
    <p>Fecha Entrada: {{ $rent->entryDate }}</p>
    <p>Fecha Salida: {{ $rent->exitDate }}</p>
    <p>Número de Días: {{ $rent->days }}</p>
    <a href="{{ route('rents.index') }}">Volver</a>
=======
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
>>>>>>> 32ed0b0bc972c143425dfb572d835b9d962fecd4
@endsection