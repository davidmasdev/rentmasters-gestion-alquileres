<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Búsqueda
        if ($request->has('search_field') && $request->filled('search_term')) {
            $searchField = $request->search_field;
            $searchTerm = $request->search_term;

            if (in_array($searchField, ['name', 'email'])) {
                $query->where($searchField, 'like', "%{$searchTerm}%");
            }
        }

        // Orden
        $sortBy = $request->get('sortBy', 'name');
        $direction = $request->get('direction', 'asc');

        // APLICAMOS el orden antes de paginar
        $query->orderBy($sortBy, $direction);

        // Paginación
        $users = $query->paginate(10)->appends($request->all());

        return view('users.index', compact('users'));
    }




    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'NIF' => 'required|regex:/^[0-9]{8}[A-Za-z]$/|unique:users,NIF',
            'phone' => 'required|regex:/^\+?\d{1,3} ?\d{6,12}$/',
            'address' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'password' => 'required|string|min:8',
            'role' => 'required|array',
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

        return redirect()->route('users.index', ['sortBy' => 'name', 'direction' => 'asc', 'page' => 1])
        ->with('success', '!Usuario creado con éxito!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
{
    $user = User::findOrFail($id);
    return view('users.edit', compact('user'));
}


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    
    $user = User::findOrFail($id);


    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $id,
        'NIF' => 'required|regex:/^[0-9]{8}[A-Za-z]$/|unique:users,NIF,' . $user->id,
        'phone' => 'required|regex:/^\+?\d{1,3} ?\d{6,12}$/',
        'address' => 'required|string|max:255',
        'country' => 'required|string|max:255',
        'password' => 'nullable|string|min:8',
        'role' => 'required|array',
    ]);
    
    $data = [
        'name' => $validated['name'],
        'email' => $validated['email'],
        'NIF' => $validated['NIF'],
        'phone' => $validated['phone'],
        'address' => $validated['address'],
        'country' => $validated['country'],
        'role' => json_encode(array_map('intval', $validated['role'])),
    ];

    if (!empty($validated['password'])) {
        $data['password'] = Hash::make($validated['password']);
    }

    $user->update($data);
    
    // $user->name = $validated['name'];
    // $user->email = $validated['email'];
    // $user->NIF = $validated['NIF'];
    // $user->phone = $validated['phone'];
    // $user->address = $validated['address'];
    // $user->country = $validated['country'];

    // // Solo cambiar si se envió nueva contraseña
    // if (!empty($validated['password'])) {
    //     $user->password = Hash::make($validated['password']);
    // }

    // $user->role = json_encode($validated['role']);
    // $user->save();

    return redirect()->route('users.index', ['sortBy' => 'name', 'direction' => 'asc', 'page' => 1])
    ->with('success', '!Usuario actualizado con éxito!');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $user = \App\Models\User::findOrFail($id);
    $user->delete();

    return redirect()->route('users.index')->with('success', '!Usuario eliminado con éxito!');
}

}
