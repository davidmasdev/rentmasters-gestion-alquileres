@extends('layouts.app')

@section('content')
    <h1>Lista de Alquileres</h1>
    <a href="{{ route('alquileres.create') }}">Nuevo Alquiler</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Fecha Entrada</th>
            <th>Fecha Salida</th>
            <th>Número de Días</th>
            <th>Acciones</th>
        </tr>
        @foreach($alquileres as $alquiler)
            <tr>
                <td>{{ $alquiler->id }}</td>
                <td>{{ $alquiler->fechaEntrada }}</td>
                <td>{{ $alquiler->fechaSalida }}</td>
                <td>{{ $alquiler->numDias }}</td>
                <td>
                    <a href="{{ route('alquileres.show', $alquiler) }}">Ver</a>
                    <a href="{{ route('alquileres.edit', $alquiler) }}">Editar</a>
                    <form action="{{ route('alquileres.destroy', $alquiler) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection