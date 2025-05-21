<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use Illuminate\Support\Facades\Auth;

class PropertyController extends Controller {
    public function index(Request $request)
    {
        // Campo por el que ordenar (por defecto, 'address')
        $sortField = $request->query('sortBy', 'address');

        // Dirección de orden (por defecto, 'asc')
        $sortDirection = $request->query('direction', 'asc');

        // Validar que solo se pueda ordenar por ciertos campos permitidos
        $allowedFields = ['address', 'price', 'rooms', 'available'];
        if (!in_array($sortField, $allowedFields)) {
            $sortField = 'address';
        }

        // Obtener propiedades ordenadas dinámicamente
        $properties = Property::orderBy($sortField, $sortDirection)->paginate(10);

        return view('properties.index', compact('properties', 'sortField', 'sortDirection'));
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
            'images' => 'required|array|min:1',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $imagePaths = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('properties', 'public'); // Guarda en storage/app/public/properties
                $imagePaths[] = $path;
            }
        }

        $request->merge([
            'user_id' => Auth::id(),
            'images' => $imagePaths
        ]);
        
        Property::create($request->all());

        return redirect()->route('properties.personal')->with('success', '¡Propiedad creada con éxito!');
    }

    public function show($id)
    {
        $property = Property::with(['owner', 'reviews.user'])->findOrFail($id);
        return view('properties.show', compact('property'));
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
            'available' => 'required|boolean',
            'images' => 'sometimes|array',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        
        if ($request->hasFile('images')) {
            $imagePaths = [];
            foreach ($request->file('images') as $image) {
                $path = $image->store('properties', 'public');
                $imagePaths[] = $path;
            }
            
            $property->images = json_encode($imagePaths);
        }

        
        $property->update($validated);

        
        $property->save();

        return redirect()->route('properties.index')->with('success', '¡Propiedad actualizada con éxito!');
    }


    public function destroy(Property $property)
    {
        $property->delete();

        return redirect()->route('properties.index')->with('success', '¡Propiedad eliminada con éxito!');
    }

    public function personal()
    {
        $user = Auth::user();
        $properties = Property::where('user_id', $user->id)->get();

        return view('properties.personal', compact('properties'));
    }
}