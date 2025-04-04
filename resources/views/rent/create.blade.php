@extends('layouts.app')

@section('content')
    <h1>Nuevo Alquiler</h1>
    <form action="{{ route('alquileres.store') }}" method="POST">
        @csrf
        <label>Fecha Entrada:</label>
        <input type="date" name="fechaEntrada" required>
        <label>Fecha Salida:</label>
        <input type="date" name="fechaSalida" required>
        <label>Número de Días:</label>
        <input type="number" name="numDias" required>
        <button type="submit">Guardar</button>
    </form>
@endsection
