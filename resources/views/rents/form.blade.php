<form action="{{ isset($rent) ? route('rents.update', $rent->id) : route('rents.store') }}" method="POST">
    @csrf
    @if(isset($rent))
        @method('PUT')
    @endif
    
    <div>
        <label for="user_id">Usuario:</label>
        <select name="user_id" id="user_id" required>
            @foreach($usuarios as $usuario)
                <option value="{{ $user->id }}" {{ isset($rent) && $rent->usuario_id == $usuario->id ? 'selected' : '' }}>
                    {{ $user->nombre }}
                </option>
            @endforeach
        </select>
    </div>
    
    <div>
        <label for="properties_id">Propiedad:</label>
        <select name="properties_id" id="property_id" required>
            @foreach($propierties as $property)
                <option value="{{ $property->id }}" {{ isset($rent) && $rent->property_id == $property->id ? 'selected' : '' }}>
                    {{ $property->titulo }}
                </option>
            @endforeach
        </select>
    </div>
    
    <div>
        <label for="entryDate">Fecha de Entrada:</label>
        <input type="date" name="entryDate" id="entryDate" value="{{ isset($rent) ? $rent->entryDate : old('entryDate') }}" required>
    </div>
    
    <div>
        <label for="exitDate">Fecha de Salida:</label>
        <input type="date" name="exitDate" id="exitDate" value="{{ isset($rent) ? $rent->exitDate : old('exitDate') }}" required>
    </div>
    
    <div>
        <label for="days">Número de Días:</label>
        <input type="number" name="days" id="days" value="{{ isset($rent) ? $rent->days : old('days') }}" required>
    </div>
    
    <div>
        <label for="numPeople">Número de Personas:</label>
        <input type="number" name="numPeople" id="numPeople" value="{{ isset($rent) ? $rent->numPeople : old('numPeople') }}" required>
    </div>
    
    <div>
        <label for="total_price">Precio Total:</label>
        <input type="number" step="0.01" name="total_price" id="total_price" value="{{ isset($rent) ? $rent->total_price : old('total_price') }}" required>
    </div>
    
    <div>
        <label for="status">Estado:</label>
        <input type="text" name="status" id="status" value="{{ isset($rent) ? $rent->status : old('status') }}" required>
    </div>
    
    <button type="submit">{{ isset($rent) ? 'Actualizar' : 'Crear' }}</button>
</form>
