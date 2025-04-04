@extends('layouts.app')

@section('content')
    <h1>Lista de alquileres</h1>
    <a href="{{ route('rents.create') }}">Nuevo alquiler</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Fecha Entrada</th>
            <th>Fecha Salida</th>
            <th>Número de Días</th>
            <th>Acciones</th>
        </tr>
        @foreach($rents as $rent)
            <tr>
                <td>{{ $rent->property_id }}</td>
                <td>{{ $rent->entryDate }}</td>
                <td>{{ $rent->exitDate }}</td>
                <td>{{ $rent->days }}</td>
                <td>
                    <a href="{{ route('rents.show', $rent) }}">Ver</a>
                    <a href="{{ route('rents.edit', $rent) }}">Editar</a>
                    <form action="{{ route('rents.destroy', $rent) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection