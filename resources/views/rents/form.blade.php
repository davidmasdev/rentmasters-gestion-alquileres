<form action="{{ isset($rent) ? route('rents.update', $rent->id) : route('rents.store') }}" method="POST">
    @csrf
    @if(isset($rent))
        @method('PUT')
    @endif
    
    <div>
        <label for="user_id">Usuario:</label>
        <select name="usuer_id" id="user_id" required>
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
        <label for="fechaEntrada">Fecha de Entrada:</label>
        <input type="date" name="fechaEntrada" id="fechaEntrada" value="{{ isset($rent) ? $rent->fechaEntrada : old('fechaEntrada') }}" required>
    </div>
    
    <div>
        <label for="fechaSalida">Fecha de Salida:</label>
        <input type="date" name="fechaSalida" id="fechaSalida" value="{{ isset($rent) ? $rent->fechaSalida : old('fechaSalida') }}" required>
    </div>
    
    <div>
        <label for="numDias">Número de Días:</label>
        <input type="number" name="numDias" id="numDias" value="{{ isset($rent) ? $rent->numDias : old('numDias') }}" required>
    </div>
    
    <div>
        <label for="numPersonas">Número de Personas:</label>
        <input type="number" name="numPersonas" id="numPersonas" value="{{ isset($rent) ? $rent->numPersonas : old('numPersonas') }}" required>
    </div>
    
    <div>
        <label for="precioTotal">Precio Total:</label>
        <input type="number" step="0.01" name="precioTotal" id="precioTotal" value="{{ isset($rent) ? $rent->precioTotal : old('precioTotal') }}" required>
    </div>
    
    <div>
        <label for="status">Estado:</label>
        <input type="text" name="status" id="status" value="{{ isset($rent) ? $rent->status : old('status') }}" required>
    </div>
    
    <button type="submit">{{ isset($rent) ? 'Actualizar' : 'Crear' }}</button>
</form>
