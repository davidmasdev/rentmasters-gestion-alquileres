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
    
    // Handle search
    if ($request->has('search_field') && $request->has('search_term') && !empty($request->search_term)) {
        $searchField = $request->search_field;
        $searchTerm = $request->search_term;
        
        if (in_array($searchField, ['name', 'email'])) {
            $query->where($searchField, 'like', "%{$searchTerm}%");
        }
    }
    
    // Handle sorting
    $sortBy = $request->sortBy ?? 'name';
    $direction = $request->direction ?? 'asc';
    
    $users = $query->orderBy($sortBy, $direction)->paginate(10);
    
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
        'NIF' => 'required|string|max:10',
        'phone' => 'required|string|max:20',
        'address' => 'required|string|max:255',
        'country' => 'required|string|max:255',
        'password' => 'required|string|min:8',
        'roles' => 'required|array',
    ]);

    $user = new \App\Models\User();
    $user->name = $validated['name'];
    $user->email = $validated['email'];
    $user->NIF = $validated['NIF'];
    $user->phone = $validated['phone'];
    $user->address = $validated['address'];
    $user->country = $validated['country'];
    $user->password = Hash::make($validated['password']);
    $user->roles = json_encode($validated['roles']);
    $user->save();

    return redirect()->route('users.index')->with('success', 'User created successfully!');
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
    



    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $id,
        'NIF' => 'required|string|max:10',
        'phone' => 'required|string|max:20',
        'address' => 'required|string|max:255',
        'country' => 'required|string|max:255',
        'password' => 'nullable|string|min:8', // <- Opcional
        'roles' => 'required|array',
    ]);

    $user = User::findOrFail($id);
    $user->name = $validated['name'];
    $user->email = $validated['email'];
    $user->NIF = $validated['NIF'];
    $user->phone = $validated['phone'];
    $user->address = $validated['address'];
    $user->country = $validated['country'];

    // Solo cambiar si se envió nueva contraseña
    if (!empty($validated['password'])) {
        $user->password = Hash::make($validated['password']);
    }

    $user->roles = json_encode($validated['roles']);
    $user->save();

    return redirect()->route('users.index')->with('success', 'User updated successfully!');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $user = \App\Models\User::findOrFail($id);
    $user->delete();

    return redirect()->route('users.index')->with('success', 'User deleted successfully!');
}

}
