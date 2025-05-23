@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">Hacer una reserva</h1>
    
    <div class="bg-white shadow-md rounded-lg p-6">
        <div class="mb-4">
            <h2 class="text-2xl font-bold mb-2">{{ $property->title }}</h2>
            <p class="text-gray-700 mb-2">{{ $property->address }}</p>
            <p class="text-gray-700 font-semibold">Precio: €{{ number_format($property->price, 2) }} por persona/día</p>
        </div>

        <form action="{{ route('reservations.store') }}" method="POST" id="reservationForm">
            @csrf
            <input type="hidden" name="property_id" value="{{ $property->id }}">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="entryDate" class="block text-sm font-medium text-gray-700 mb-1">Fecha de entrada</label>
                    <input type="date" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50 @error('entryDate') border-red-500 @enderror"
                        name="entryDate" id="entryDate" required>
                    @error('entryDate') <div class="text-red-500 text-sm mt-1">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label for="exitDate" class="block text-sm font-medium text-gray-700 mb-1">Fecha de salida</label>
                    <input type="date" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50 @error('exitDate') border-red-500 @enderror"
                        name="exitDate" id="exitDate" required>
                    @error('exitDate') <div class="text-red-500 text-sm mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-6">
                <label for="guests" class="block text-sm font-medium text-gray-700 mb-1">Número de huéspedes</label>
                <input type="number" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50 @error('guests') border-red-500 @enderror"
                    name="guests" id="guests" min="1" required>
                @error('guests') <div class="text-red-500 text-sm mt-1">{{ $message }}</div> @enderror
            </div>

        <input type="hidden" name="days" id="days">

            <div class="mb-6">
                <label for="price_preview" class="block text-sm font-medium text-gray-700 mb-1">Precio total</label>
                <input type="text" class="w-full rounded-md border-gray-300 bg-gray-100 shadow-sm" id="price_preview" readonly>
                <input type="hidden" name="total_price" id="total_price">
            </div>

            <div class="flex justify-between">
                <a href="{{ url()->previous() }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition duration-200">
                    Volver
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition duration-200">
                    Confirmar reserva
                </button>
            </div>
        </form>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const entryDate = document.getElementById('entryDate');
        const exitDate = document.getElementById('exitDate');
        const guestsInput = document.getElementById('guests');
        const daysInput = document.getElementById('days');
        const totalPriceInput = document.getElementById('total_price');
        const pricePreview = document.getElementById('price_preview');
        const propertyPrice = {{ $property->price ?? 0 }};

        function calculateTotal() {
            const entry = new Date(entryDate.value);
            const exit = new Date(exitDate.value);
            const guests = parseInt(guestsInput.value);

            if (!isNaN(entry) && !isNaN(exit) && !isNaN(guests) && propertyPrice > 0) {
                const timeDiff = exit - entry;
                const days = Math.ceil(timeDiff / (1000 * 60 * 60 * 24));
                if (days > 0 && guests > 0) {
                    const total = days * guests * propertyPrice;
                    daysInput.value = days;
                    totalPriceInput.value = total.toFixed(2);
                    pricePreview.value = `€${total.toFixed(2)} (${days} días × ${guests} huéspedes × ${propertyPrice}€)`;
                } else {
                    daysInput.value = '';
                    totalPriceInput.value = '';
                    pricePreview.value = '';
                }
            }
        }

        entryDate.addEventListener('change', calculateTotal);
        exitDate.addEventListener('change', calculateTotal);
        guestsInput.addEventListener('input', calculateTotal);

        // Set minimum dates
        const today = new Date();
        const tomorrow = new Date(today);
        tomorrow.setDate(tomorrow.getDate() + 1);
        
        const formatDate = (date) => {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        };
        
        entryDate.min = formatDate(today);
        entryDate.addEventListener('change', function() {
            const selectedEntry = new Date(this.value);
            const nextDay = new Date(selectedEntry);
            nextDay.setDate(nextDay.getDate() + 1);
            exitDate.min = formatDate(nextDay);
            
            // If exit date is before new entry date + 1, reset it
            if (exitDate.value && new Date(exitDate.value) <= selectedEntry) {
                exitDate.value = formatDate(nextDay);
            }
            
            calculateTotal();
        });
    });
</script>
@endsection