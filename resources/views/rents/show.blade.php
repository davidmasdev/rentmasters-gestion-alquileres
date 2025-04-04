@extends('layouts.app')

@section('content')
    <h1>Detalles del Alquiler</h1>
    <p>ID: {{ $rent->id }}</p>
    <p>Fecha Entrada: {{ $rent->fechaEntrada }}</p>
    <p>Fecha Salida: {{ $rent->fechaSalida }}</p>
    <p>Número de Días: {{ $rent->numDias }}</p>
    <a href="{{ route('alquileres.index') }}">Volver</a>
@endsection