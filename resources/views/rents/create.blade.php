    @extends('layouts.app')

    @section('content')
    <div class="container">
        <h1 class="fs-5 mb-3">Añadir nuevo alquiler</h1>
        <form action="{{ route('rents.store') }}" method="POST" id="rentForm">
            @csrf

            <div class="mb-3">
                <label for="property_id" class="form-label">Propiedad</label>
                <select class="form-select @error('property_id') is-invalid @enderror" name="property_id" id="property_id" required>
                    <option value="">Elige una propiedad</option>
                    @foreach($availableProperties as $property)
                        <option value="{{ $property->id }}" data-price="{{ $property->price ?? 0 }}">
                            {{ $property->title ?? 'Unnamed property' }} - €{{ number_format($property->price ?? 0, 2) }}
                        </option>
                    @endforeach
                </select>
                @error('property_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="entryDate" class="form-label">Fecha de entrada</label>
                <input type="date" class="form-control @error('entryDate') is-invalid @enderror"
                    name="entryDate" id="entryDate" required>
                @error('entryDate') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="exitDate" class="form-label">Fecha de salida</label>
                <input type="date" class="form-control @error('exitDate') is-invalid @enderror"
                    name="exitDate" id="exitDate" required>
                @error('exitDate') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="guests" class="form-label">Número de huéspedes</label>
                <input type="number" class="form-control @error('guests') is-invalid @enderror"
                    name="guests" id="guests" min="1" required>
                @error('guests') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <input type="hidden" name="days" id="days">

            <div class="mb-3">
                <label for="price_preview" class="form-label">Precio total</label>
                <input type="text" class="form-control" id="price_preview" readonly>
                <input type="hidden" name="total_price" id="total_price">
            </div>

            <button type="submit" class="btn btn-success w-100 mt-2">Guardar</button>
            <button type="button" class="btn btn-secondary w-100 mt-2 mb-4" onclick="history.back()">Cancelar</button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const entryDate = document.getElementById('entryDate');
            const exitDate = document.getElementById('exitDate');
            const propertySelect = document.getElementById('property_id');
            const guestsInput = document.getElementById('guests');
            const daysInput = document.getElementById('days');
            const totalPriceInput = document.getElementById('total_price');
            const pricePreview = document.getElementById('price_preview');

            function calculateTotal() {
                const entry = new Date(entryDate.value);
                const exit = new Date(exitDate.value);
                const guests = parseInt(guestsInput.value);
                const selectedOption = propertySelect.selectedOptions[0];
                const pricePerPersonPerDay = parseFloat(selectedOption?.dataset.price || 0);

                if (!isNaN(entry) && !isNaN(exit) && !isNaN(guests) && pricePerPersonPerDay > 0) {
                    const timeDiff = exit - entry;
                    const days = Math.ceil(timeDiff / (1000 * 60 * 60 * 24));
                    if (days > 0 && guests > 0) {
                        const total = days * guests * pricePerPersonPerDay;
                        daysInput.value = days;
                        totalPriceInput.value = total.toFixed(2);
                        pricePreview.value = `€${total.toFixed(2)}`;
                    } else {
                        daysInput.value = '';
                        totalPriceInput.value = '';
                        pricePreview.value = '';
                    }
                }
            }

            entryDate.addEventListener('change', calculateTotal);
            exitDate.addEventListener('change', calculateTotal);
            propertySelect.addEventListener('change', calculateTotal);
            guestsInput.addEventListener('input', calculateTotal);
        });
    </script>
    @endsection
