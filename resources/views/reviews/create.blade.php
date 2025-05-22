@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-6">
        <div class="max-w-2xl mx-auto bg-white shadow-md rounded-lg p-6">
            <h2 class="text-2xl font-bold mb-4">Crear reseña</h2>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('reviews.store') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label for="property_id" class="block text-gray-700 font-medium">Propiedad</label>
                    <select name="property_id" id="property_id" class="w-full p-2 border border-gray-300 rounded-lg focus:ring focus:ring-blue-200">
                        <option value="">Elige una propiedad</option>
                        @foreach($properties as $property)
                            <option value="{{ $property->id }}">{{ $property->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label for="rating" class="block text-gray-700 font-medium">Valoración</label>
                    <select name="rating" id="rating" class="w-full p-2 border border-gray-300 rounded-lg focus:ring focus:ring-blue-200">
                        @for ($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}">{{ $i }} Estrellas</option>
                        @endfor
                    </select>
                </div>

                <div class="mb-4">
                    <label for="comment" class="block text-gray-700 font-medium">Comentario</label>
                    <textarea name="comment" id="comment" rows="4" class="w-full p-2 border border-gray-300 rounded-lg focus:ring focus:ring-blue-200"></textarea>
                </div>

                <div class="mb-4">
                    <label for="date" class="block text-gray-700 font-medium">Fecha</label>
                    <input type="date" name="date" id="date" value="{{ date('Y-m-d') }}" class="w-full p-2 border border-gray-300 rounded-lg focus:ring focus:ring-blue-200">
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Enviar</button>
                    <a href="{{ route('reviews.index') }}" class="bg-gray-500 text-white px-4 py-2 ml-2 rounded-lg hover:bg-gray-600">Volver</a>
                </div>
            </form>
        </div>
    </div>
@endsection