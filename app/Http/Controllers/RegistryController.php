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
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed',
            'roles' => 'required|array',
        ]);
        // Filtro de roles seguros: solo 2 (Owner) o 3 (Client)
        $allowedRoles = ['2', '3'];
        $inputRoles = array_intersect($validated['roles'], $allowedRoles);

        // Si han elegido Owner (2), añadimos Client (3) si no está
        if (in_array('2', $inputRoles) && !in_array('3', $inputRoles)) {
            $inputRoles[] = '3';
        }
        $user = new User();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->NIF = $validated['NIF'];
        $user->phone = $validated['phone'];
        $user->address = $validated['address'];
        $user->country = $validated['country'];
        $user->password = Hash::make($validated['password']);
        $user->roles = json_encode($inputRoles);
        $user->save();

        return redirect()->route('registry.success')->with('success', '¡Registro completado con éxito!');
    }
    public function success()
    {
        return view('registry.success');
    }
}

