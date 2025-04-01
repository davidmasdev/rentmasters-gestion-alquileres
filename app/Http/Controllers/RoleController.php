<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $sortOrder = $request->query('order', 'asc'); 
        $roles = Role::orderBy('name', $sortOrder)->paginate(2); 
    
        return view('roles.index', compact('roles', 'sortOrder'));
    }
    

    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Rol eliminado correctamente.');
    }
}
