@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="fs-5 mb-3">Detalles del alquiler</h1>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Fecha de entrada</th>
                <th>Fecha de salida</th>
                <th>Número de días</th>
                <th>Precio total</th>
                <th>Estado</th>
                <th>Acciones</th>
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
                    <a href="{{ route('rents.index') }}" class="btn btn-warning btn-sm">Volver</a>
                </td>
            </tr>
        </tbody>
    </table>
</div>
@endsection