<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rent;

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
        return view('rents.create');
    }

    /**
     * Almacena un nuevo alquiler en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'property_id' => 'required|exists:propierties,id',
            'entryDate' => 'required|date',
            'exitDate' => 'required|date|after:entryDate',
            'guests' => 'required|number|min:1',
            'total_price' => 'required|numeric|min:0',
        ]);

        $rent = Rent::create($request->all());
        return redirect()->route('rents.index');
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
    public function update(Request $request, $id)
    {
        $rent = Rent::findOrFail($id);
        
        $request->validate([
            'fecha_fin' => 'date|after:fecha_inicio',
            'precio_total' => 'numeric|min:0',
        ]);
        
        $rent->update($request->all());
        return redirect()->route('rents.index');
    }

    /**
     * Elimina un alquiler.
     */
    public function destroy($id)
    {
        $rent = Rent::findOrFail($id);
        $rent->delete();
        return redirect()->route('rents.index');
    }
    public function misReservas()
    {
        $user = auth()->user();


        if (!$user) {
            return redirect()->route('login.form')->with('error', 'Debes iniciar sesión para ver tus reservas.');
        }

        $reservas = Rent::with('propiedad')
            ->where('user_id', $user->id)
            ->orderByDesc('entryDate')
            ->get();

        return view('MisReservas.misReservas', compact('reservas'));
    }

}