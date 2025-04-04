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
        
        $alquileres = Rent::orderBy($orden, $direccion)->paginate(10);
        return response()->json($alquileres);
    }

    /**
     * Muestra el formulario para crear un nuevo alquiler.
     */
    public function create()
    {
        return view('alquileres.create');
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

        $alquiler = Rent::create($request->all());
        return redirect()->route('alquileres.index');
    }

    /**
     * Muestra un alquiler específico.
     */
    public function show($id)
    {
        $alquiler = Rent::findOrFail($id);
        return view('alquileres.show', compact('alquiler'));
    }

    /**
     * Muestra el formulario para editar un alquiler.
     */
    public function edit($id)
    {
        $alquiler = Rent::findOrFail($id);
        return view('alquileres.edit', compact('alquiler'));
    }

    /**
     * Actualiza un alquiler existente.
     */
    public function update(Request $request, $id)
    {
        $alquiler = Rent::findOrFail($id);
        
        $request->validate([
            'fecha_fin' => 'date|after:fecha_inicio',
            'precio_total' => 'numeric|min:0',
        ]);
        
        $alquiler->update($request->all());
        return redirect()->route('alquileres.index');
    }

    /**
     * Elimina un alquiler.
     */
    public function destroy($id)
    {
        $alquiler = Rent::findOrFail($id);
        $alquiler->delete();
        return redirect()->route('alquileres.index');
    }
}
