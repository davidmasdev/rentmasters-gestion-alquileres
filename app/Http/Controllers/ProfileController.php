<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|regex:/^\+?\d{1,3} ?\d{6,12}$/',
            'address' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:100',
        ], [
            'phone.regex' => 'El número de teléfono debe tener un formato válido (ej. +34 612345678).'
        ]);
        

        $user->update($request->only('name','phone', 'address', 'country'));

        return redirect()->route('profile.show')->with('success', 'Perfil actualizado correctamente.');
    }
}

