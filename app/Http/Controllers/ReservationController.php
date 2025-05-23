<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rent;
use App\Models\Property;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    /**
     * Muestra el formulario para hacer una reserva.
     */
    public function create($propertyId)
    {
        $property = Property::findOrFail($propertyId);
        return view('reservations.create', compact('property'));
    }

    /**
     * Almacena un nuevo alquiler en la base de datos.
     */
public function store(Request $request)
{
    try {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'entryDate' => 'required|date|before:exitDate',
            'exitDate' => 'required|date|after:entryDate',
            'guests' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
            'days' => 'required|integer|min:1'
        ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
        \Log::error('Errores de validación: ', $e->errors());
        throw $e; // sigue redirigiendo con errores
    }

    // Verificar si el usuario está autenticado
    if (!auth()->check()) {
        return redirect()->route('login.form')
            ->with('error', 'Tienes que estar logeado para hacer una reseva.');
    }

    // Validar disponibilidad
    $exists = Rent::where('property_id', $request->property_id)
        ->where(function ($query) use ($request) {
            $query->whereBetween('entryDate', [$request->entryDate, $request->exitDate])
                ->orWhereBetween('exitDate', [$request->entryDate, $request->exitDate])
                ->orWhere(function ($query) use ($request) {
                    $query->where('entryDate', '<=', $request->entryDate)
                            ->where('exitDate', '>=', $request->exitDate);
                });
        })->exists();

    if ($exists) {
        return back()->withErrors(['entryDate' => 'La propiedad no está disponible en estas fechas.'])->withInput();
    }

    try {
        // Crear la reserva con el ID del usuario explícitamente
        $userId = auth()->id();
        
        Rent::create([
            'user_id' => $userId,
            'property_id' => $request->property_id,
            'entryDate' => $request->entryDate,
            'exitDate' => $request->exitDate,
            'guests' => $request->guests,
            'total_price' => $request->total_price,
            'days' => $request->days,
            'status' => 'Pendiente'  // Añadir el campo status con valor 'Pending'
        ]);

        // Cambiar la redirección a una ruta apropiada para reservaciones
        return redirect()->route('properties.show', $request->property_id)
            ->with('success', '¡Reserva creada con éxito!');
    } catch (\Exception $e) {
        \Log::error('Error al crear la reserva: ' . $e->getMessage());
        return back()->withErrors(['general' => 'Un error ocasionado mientras se creaba tu reserva. Por favor, inténtelo de nuevo.'])->withInput();
    }
}

}