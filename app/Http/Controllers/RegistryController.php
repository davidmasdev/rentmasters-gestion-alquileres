<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegistryController extends Controller
{
    public function showForm()
    {
        return view('registry.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'NIF' => 'required|string|max:10|unique:users,NIF',
            'phone' => 'required|regex:/^\+?\d{1,3} ?\d{6,12}$/',
            'address' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|array',
            'role.*' => 'in:2,3', // 2 = Owner, 3 = Client
        ]);
        
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'NIF' => $validated['NIF'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'country' => $validated['country'],
            'password' => Hash::make($validated['password']),
            'role' => json_encode(array_map('intval', $validated['role'])), // <- solución importante
        ]);

        return redirect()->route('registry.success')->with('success', '¡Registro completado con éxito!');
    }
    
    public function success()
    {
        return view('registry.success');
    }
}

