<?php
// filepath: /home/david/College/dss/DSS-G03E03-ProyectoRentMasters/app/Http/Controllers/Auth/LoginController.php

namespace App\Http\Controllers;

class LoginController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    // public function login(Request $request)
    // {
    //     // Lógica para manejar el inicio de sesión
    // }
}