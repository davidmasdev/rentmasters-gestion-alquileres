<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Auth;

class LoginController extends Controller
{
    public function showForm()
    {
        if (auth()->check()) {
            $userName = auth()->user()->name; // Obtén el nombre del usuario autenticado
            return view('login.greeting', ['name' => $userName]); // Muestra una vista de saludo
        }

        return view('login.form');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (auth()->attempt($credentials)) {
            return redirect()->intended('/login'); // Redirect to a dashboard or home page
        }

        return back()->withErrors([
            'email' => 'Las credenciales introducidas no son correctas.',
        ]);
    }
    
    public function logout()
    {
        Auth::logout();
        return redirect('/')->with('success', 'Sesión cerrada correctamente.');
    }   
}