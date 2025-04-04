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
        $orden = $request->query('orden', 'fecha_inicio');
        $direccion = $request->query('direccion', 'asc');
        
        $rents = Rent::orderBy($orden, $direccion)->paginate(10);
        return response()->json($rents);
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
            'cliente_id' => 'required|exists:clientes,id',
            'vehiculo_id' => 'required|exists:vehiculos,id',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'precio_total' => 'required|numeric|min:0',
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
}
