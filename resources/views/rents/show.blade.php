@extends('layouts.app')

@section('content')
    <h1>Detalles del Alquiler</h1>
    <p>ID: {{ $rent->property_id }}</p>
    <p>Fecha Entrada: {{ $rent->entryDate }}</p>
    <p>Fecha Salida: {{ $rent->exitDate }}</p>
    <p>Número de Días: {{ $rent->days }}</p>
    <a href="{{ route('rents.index') }}">Volver</a>
@endsection