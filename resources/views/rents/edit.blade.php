@extends('layouts.app')

@section('content')
    <h1>Editar alquiler</h1>
    <form action="{{ route('rents.update', $rent) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Fecha Entrada:</label>
        <input type="date" name="fechaEntrada" value="{{ $rent->fechaEntrada }}" required>
        <label>Fecha Salida:</label>
        <input type="date" name="fechaSalida" value="{{ $rent->fechaSalida }}" required>
        <label>Número de Días:</label>
        <input type="number" name="numDias" value="{{ $rent->numDias }}" required>
        <button type="submit">Actualizar</button>
    </form>
@endsection