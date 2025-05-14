<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $properties = Property::with('owner')->paginate(9);

        return view('home', compact('properties'));
    }

    public function search(Request $request)
    {
        $query = Property::query();

        // Filtro por búsqueda de texto (título o dirección)
        if ($request->filled('search')) {
            $search = strtolower($request->input('search'));
            $query->where(function($q) use ($search) {
                $q->whereRaw('LOWER(title) LIKE ?', ['%' . $search . '%'])
                  ->orWhereRaw('LOWER(address) LIKE ?', ['%' . $search . '%']);
            });
        }

        // Filtro por precio máximo (slider)
        if ($request->filled('max_price')) {
            $maxPrice = (float) $request->input('max_price');
            $query->where('price', '<=', $maxPrice);
        }

        // Filtro por habitaciones
        if ($request->filled('rooms')) {
            $rooms = (int) $request->input('rooms');
            $query->where('rooms', '>=', $rooms);
        }

        // Filtro por baños
        if ($request->filled('bathrooms')) {
            $bathrooms = (int) $request->input('bathrooms');
            $query->where('bathrooms', '>=', $bathrooms);
        }

        // Ordenar resultados
        if ($request->filled('order_by')) {
            if ($request->order_by === 'price_asc') {
                $query->orderBy('price', 'asc');
            } elseif ($request->order_by === 'price_desc') {
                $query->orderBy('price', 'desc');
            }
            // Si es 'relevance' o vacío, no se aplica orden extra
        }

        // Obtener propiedades con relación owner
        $properties = $query->with('owner')->paginate(9);

        return view('home', compact('properties'));
    }
}
