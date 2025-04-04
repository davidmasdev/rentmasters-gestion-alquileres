<form action="{{ isset($alquiler) ? route('alquileres.update', $alquiler->id) : route('alquileres.store') }}" method="POST">
    @csrf
    @if(isset($alquiler))
        @method('PUT')
    @endif
    
    <div>
        <label for="usuario_id">Usuario:</label>
        <select name="usuario_id" id="usuario_id" required>
            @foreach($usuarios as $usuario)
                <option value="{{ $usuario->id }}" {{ isset($alquiler) && $alquiler->usuario_id == $usuario->id ? 'selected' : '' }}>
                    {{ $usuario->nombre }}
                </option>
            @endforeach
        </select>
    </div>
    
    <div>
        <label for="propiedad_id">Propiedad:</label>
        <select name="propiedad_id" id="propiedad_id" required>
            @foreach($propiedades as $propiedad)
                <option value="{{ $propiedad->id }}" {{ isset($alquiler) && $alquiler->propiedad_id == $propiedad->id ? 'selected' : '' }}>
                    {{ $propiedad->titulo }}
                </option>
            @endforeach
        </select>
    </div>
    
    <div>
        <label for="fechaEntrada">Fecha de Entrada:</label>
        <input type="date" name="fechaEntrada" id="fechaEntrada" value="{{ isset($alquiler) ? $alquiler->fechaEntrada : old('fechaEntrada') }}" required>
    </div>
    
    <div>
        <label for="fechaSalida">Fecha de Salida:</label>
        <input type="date" name="fechaSalida" id="fechaSalida" value="{{ isset($alquiler) ? $alquiler->fechaSalida : old('fechaSalida') }}" required>
    </div>
    
    <div>
        <label for="numDias">Número de Días:</label>
        <input type="number" name="numDias" id="numDias" value="{{ isset($alquiler) ? $alquiler->numDias : old('numDias') }}" required>
    </div>
    
    <div>
        <label for="numPersonas">Número de Personas:</label>
        <input type="number" name="numPersonas" id="numPersonas" value="{{ isset($alquiler) ? $alquiler->numPersonas : old('numPersonas') }}" required>
    </div>
    
    <div>
        <label for="precioTotal">Precio Total:</label>
        <input type="number" step="0.01" name="precioTotal" id="precioTotal" value="{{ isset($alquiler) ? $alquiler->precioTotal : old('precioTotal') }}" required>
    </div>
    
    <div>
        <label for="status">Estado:</label>
        <input type="text" name="status" id="status" value="{{ isset($alquiler) ? $alquiler->status : old('status') }}" required>
    </div>
    
    <button type="submit">{{ isset($alquiler) ? 'Actualizar' : 'Crear' }}</button>
</form>
