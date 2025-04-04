@extends('layouts.app')

@section('content')
    <h1>Detalles del Alquiler</h1>
    <p>ID: {{ $alquiler->id }}</p>
    <p>Fecha Entrada: {{ $alquiler->fechaEntrada }}</p>
    <p>Fecha Salida: {{ $alquiler->fechaSalida }}</p>
    <p>Número de Días: {{ $alquiler->numDias }}</p>
    <a href="{{ route('alquileres.index') }}">Volver</a>
@endsection