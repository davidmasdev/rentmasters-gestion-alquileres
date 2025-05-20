@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-6">
        <!-- Título de la página -->
        <p class="text-3xl font-bold text-black mb-6">{{ $property->title }}</p>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Celda de mensaje de no disponibilidad (a la derecha) 
            @if (!$property->available)
                <div class="absolute right-0 top-1/2 transform -translate-y-1/2 bg-red-500 text-white p-4 rounded-lg shadow-lg">
                    <p class="font-semibold">La casa no está disponible.</p>
                </div>
            @endif-->
            <!-- Detalles de la propiedad (Izquierda) -->
            <div class="bg-white shadow-md rounded-lg p-6">
                <h2 class="text-2xl font-bold mb-4">Property Details</h2>

                <div class="mb-4">
                    <h3 class="text-lg font-semibold">Description:</h3>
                    <p class="text-gray-700">{{ $property->description }}</p>
                </div>

                <div class="mb-4">
                    <h3 class="text-lg font-semibold">Address:</h3>
                    <p class="text-gray-700">{{ $property->address }}</p>
                </div>

                <div class="mb-4">
                    <h3 class="text-lg font-semibold">Price:</h3>
                    <p class="text-gray-700">{{ number_format($property->price, 2) }} €</p>
                </div>

                <div class="mb-4">
                    <h3 class="text-lg font-semibold">Size:</h3>
                    <p class="text-gray-700">{{ $property->meters }} m²</p>
                </div>

                <div class="mb-4">
                    <h3 class="text-lg font-semibold">Rooms:</h3>
                    <p class="text-gray-700">{{ $property->rooms }}</p>
                </div>

                <div class="mb-4">
                    <h3 class="text-lg font-semibold">Bathrooms:</h3>
                    <p class="text-gray-700">{{ $property->bathrooms }}</p>
                </div>
                <!--
                <div class="mb-4">
                    <h3 class="text-lg font-semibold">Available:</h3>
                    <p class="text-gray-700">{{ $property->available ? 'Yes' : 'No' }}</p>
                </div>-->

                <div class="mb-4">
                    <h3 class="text-lg font-semibold">Average rating:</h3>
                    <p class="text-lg text-gray-800 font-semibold"><p>{{ $property->reviewCount() }} reviews &bullet; Avg: {{ number_format($property->averageRating(), 1) }} / 5</p></p>
                </div>
            </div>

            <!-- Detalles del propietario (Centro) -->
            <div class="bg-white shadow-md rounded-lg p-6 mt-6 lg:mt-0">
                <h2 class="text-2xl font-bold mb-4">Host Information</h2>

                <div class="mb-4">
                    <h3 class="text-lg font-semibold">Host Name:</h3>
                    <p class="text-gray-700 text-lg font-bold">{{ $property->owner->name }}</p>
                </div>

                <div class="mb-4">
                    <h3 class="text-lg font-semibold">Email Address:</h3>
                    <p class="text-gray-700 text-lg font-bold">{{ $property->owner->email }}</p>
                </div>

                <div class="mb-4">
                    <h3 class="text-lg font-semibold">Phone Number:</h3>
                    <p class="text-gray-700 text-lg font-bold">{{ $property->owner->phone }}</p>
                </div>

                <div class="mb-4">
                    <h3 class="text-lg font-semibold">Address:</h3>
                    <p class="text-gray-700 text-lg font-bold">{{ $property->owner->address }}</p>
                </div>

                <div class="mb-4">
                    <h3 class="text-lg font-semibold">Country:</h3>
                    <p class="text-gray-700 text-lg font-bold">{{ $property->owner->country }}</p>
                </div>
            </div>

            <!-- Botón de reserva (Derecha) -->
            <div class="bg-white shadow-md rounded-lg p-6 mt-6 lg:mt-0 flex flex-col items-center justify-center space-y-4">
                <p class="text-2xl font-semibold text-gray-700 ">MAKE YOUR RESERVATION HERE</p>
                <div class="flex justify-center">
                    <svg class="w-6 h-6 text-black-600 animate-bounce mt-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
                <a href="{{ route('reservations.create', $property->id) }}"
                class="bg-blue-600 text-white px-6 py-3 rounded-lg text-lg font-semibold hover:bg-blue-700 transition duration-200">
                    Book Now
                </a>
            </div>
        </div>

        <!-- Reseñas centradas abajo -->
        <div class="bg-white shadow-md rounded-lg p-6 mt-6">
            <h2 class="text-2xl font-bold mb-4 text-center">Reviews</h2>

            @forelse($property->reviews as $review)
                <div class="mb-6 border-b pb-4">
                    <div class="mb-2">
                        <h3 class="text-lg font-semibold">User Name:</h3>
                        <p class="text-gray-700 font-bold">{{ $review->user->name }}</p>
                    </div>

                    <div class="mb-2">
                        <h3 class="text-lg font-semibold">Rating:</h3>
                        <p class="text-yellow-600 font-bold">{{ $review->rating }} / 5</p>
                    </div>

                    <div class="mb-2">
                        <h3 class="text-lg font-semibold">Date:</h3>
                        <p class="text-gray-700">{{ $review->date }}</p>
                    </div>

                    <div class="mb-2">
                        <h3 class="text-lg font-semibold">Comment:</h3>
                        <p class="text-gray-700 italic">"{{ $review->comment }}"</p>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-center">This property has no reviews yet.</p>
            @endforelse
        </div>
    </div>
@endsection
