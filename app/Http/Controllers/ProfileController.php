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

    public function update(Request $request)
    {
        $user = Auth::user();

        // Validar solo campos editables
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
        ]);

        // Actualizar campos permitidos
        $user->update($request->only('name', 'phone', 'address', 'country'));

        return redirect()->route('profile.show')->with('success', 'Perfil actualizado correctamente.');
    }
}

