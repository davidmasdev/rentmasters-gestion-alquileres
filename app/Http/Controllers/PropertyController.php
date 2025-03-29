<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $sortBy = $request->get('sortBy', 'price'); // Ordenar por precio por defecto
        $direction = $request->get('direction', 'asc');

        $properties = Property::orderBy($sortBy, $direction)->paginate(10);

        return view('properties.index', compact('properties', 'sortBy', 'direction'));
    }

    public function create()
    {
        return view('properties.create');
    }

    public function store(Request $request)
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

        Property::create($validated);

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
