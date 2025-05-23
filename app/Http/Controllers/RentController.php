<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rent;
use App\Models\Property;
use Illuminate\Support\Facades\Auth;

class RentController extends Controller
{
    /**
     * Muestra una lista paginada de alquileres con opción de ordenación.
     */
    public function index(Request $request)
    {
        $orden = $request->query('orden', 'entryDate');
        $direccion = $request->query('direccion', 'asc');
        
        $rents = Rent::orderBy($orden, $direccion)->paginate(10);
        return view('rents.index', compact('rents', 'orden', 'direccion'));
    }

    /**
     * Muestra el formulario para crear un nuevo alquiler.
     */
    public function create()
    {
        
        // Obtener propiedades disponibles (ajusta el criterio si es necesario)
        $availableProperties = Property::all();
        return view('rents.create', compact('availableProperties'));
    }

    /**
     * Almacena un nuevo alquiler en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'entryDate' => 'required|date|after_or_equal:today',
            'exitDate' => 'required|date|after:entryDate',
            'guests' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
        ]);

        // Obtener propiedad y calcular días
        $property = Property::findOrFail($request->property_id);
        $entry = new \DateTime($request->entryDate);
        $exit = new \DateTime($request->exitDate);
        $days = $entry->diff($exit)->days;

        // Calcular precio total
        $totalPrice = $days * $property->price * $request->guests;

        // Crear el alquiler
        $rent = Rent::create([
            'user_id' => 1,
            'property_id' => $property->id,
            'entryDate' => $request->entryDate,
            'exitDate' => $request->exitDate,
            'guests' => $request->guests,
            'days' => $days,
            'total_price' => $totalPrice,
            'status' => 'Pendiente',
        ]);

        return redirect()->route('rents.index')->with('success', '¡Reserva creada con éxito!');
    }

    /**
     * Muestra un alquiler específico.
     */
    public function show($id)
    {
        $rent = Rent::findOrFail($id);
        return view('rents.show', compact('rent'));
    }

    /**
     * Muestra el formulario para editar un alquiler.
     */
    public function edit($id)
    {
        $rent = Rent::findOrFail($id);
        return view('rents.edit', compact('rent'));
    }

    /**
     * Actualiza un alquiler existente.
     */
    public function update(Request $request, Rent $rent)
    {
        $request->validate([
            'entryDate' => 'required|date|after_or_equal:today',
            'exitDate' => 'required|date|after:entryDate',
            'guests' => 'required|integer|min:1',
            'property_id' => 'required|exists:properties,id',
        ]);

        $property = Property::findOrFail($request->property_id);
        $entry = new \DateTime($request->entryDate);
        $exit = new \DateTime($request->exitDate);
        $days = $entry->diff($exit)->days;

        $totalPrice = $days * $property->price * $request->guests;

        $rent->update([
            'property_id' => $property->id,
            'entryDate' => $request->entryDate,
            'exitDate' => $request->exitDate,
            'guests' => $request->guests,
            'days' => $days,
            'total_price' => $totalPrice,
            'status' => 'Pendiente',
        ]);

        return redirect()->route('rents.index')->with('success', '¡Reserva actualizada con éxito!');
    }

    

    /**
     * Elimina un alquiler.
     */
    public function destroy($id)
    {
        $rent = Rent::findOrFail($id);
        $rent->delete();
        return redirect()->route('rents.index')->with('success', '¡Reserva eliminada con éxito!');
    }
    public function misReservas()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login.form')->with('error', 'Debes iniciar sesión para ver tus reservas.');
        }

        $reservas = Rent::with('property')
            ->where('user_id', $user->id)
            ->orderByDesc('entryDate')
            ->get();

        return view('MisReservas.misReservas', compact('reservas'));
    }
}