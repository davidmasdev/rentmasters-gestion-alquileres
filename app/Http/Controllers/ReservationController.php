<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rent;
use App\Models\Property;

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
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'entryDate' => 'required|date|before:exitDate',
            'exitDate' => 'required|date|after:entryDate',
            'guests' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0'
        ]);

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

        Rent::create([
            'property_id' => $request->property_id,
            'entryDate' => $request->entryDate,
            'exitDate' => $request->exitDate,
            'guests' => $request->guests,
            'total_price' => $request->total_price
        ]);

        return redirect()->route('rents.index')->with('success', '¡Reserva creada con éxito!');
    }

}