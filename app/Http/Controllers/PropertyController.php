<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        // Campo por defecto
        $sortBy = $request->get('sortBy', 'address');
        
        // Si se ha cambiado el campo de ordenación y no se especificó dirección, usar 'asc' por defecto
        if ($request->has('sortBy') && !$request->has('toggleDirection') && !$request->filled('direction')) {
            $direction = 'asc';
        } else {
            // Obtener la dirección actual (por defecto 'asc')
            $direction = $request->get('direction', 'asc');
            
            // Si se pulsó el botón de ordenación, alternar la dirección
            if ($request->has('toggleDirection')) {
                $direction = ($direction === 'asc') ? 'desc' : 'asc';
            }
        }
        
        // Obtener propiedades ordenadas
        $properties = Property::orderBy($sortBy, $direction)->paginate(10);
        
        return view('properties.index', compact('properties', 'sortBy', 'direction'));
    }
    
    public function create()
    {
        return view('properties.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'address' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'meters' => 'required|numeric|min:1',
            'rooms' => 'required|integer|min:1',
            'bathrooms' => 'required|integer|min:1',
            'available' => 'boolean',
        ]);

        $request->merge(['user_id' => rand(1, 6)]);
        
        Property::create($request->all());

        return redirect()->route('properties.index')->with('success', 'Property created successfully!');
    }

    public function edit(Property $property)
    {
        return view('properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'address' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'meters' => 'required|numeric|min:1',
            'rooms' => 'required|integer|min:1',
            'bathrooms' => 'required|integer|min:1',
            'available' => 'boolean',
        ]);

        $property->update($validated);

        return redirect()->route('properties.index')->with('success', 'Property updated successfully!');
    }

    public function destroy(Property $property)
    {
        $property->delete();

        return redirect()->route('properties.index')->with('success', 'Property deleted successfully!');
    }
}
