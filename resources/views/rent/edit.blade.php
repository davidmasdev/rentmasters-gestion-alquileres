@extends('layouts.app')

@section('content')
    <h1>Editar Alquiler</h1>
    <form action="{{ route('alquileres.update', $alquiler) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Fecha Entrada:</label>
        <input type="date" name="fechaEntrada" value="{{ $alquiler->fechaEntrada }}" required>
        <label>Fecha Salida:</label>
        <input type="date" name="fechaSalida" value="{{ $alquiler->fechaSalida }}" required>
        <label>Número de Días:</label>
        <input type="number" name="numDias" value="{{ $alquiler->numDias }}" required>
        <button type="submit">Actualizar</button>
    </form>
@endsection