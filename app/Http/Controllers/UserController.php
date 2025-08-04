<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use App\Models\User; 

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::paginate(10); // <-- paginación
        $roles = \Spatie\Permission\Models\Role::all();
        return view('user.user', compact('users', 'roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = \Spatie\Permission\Models\Role::all();
        return view('user.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'estado' => 'required|in:activo,inactivo',
            'role' => 'required|exists:roles,name'
        ], [
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.required' => 'La contraseña es obligatoria.',
        ]);

        $user = new User([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => \Illuminate\Support\Facades\Hash::make($request->input('password')),
            'estado' => $request->input('estado'),
        ]);
        $user->save();

        $user->assignRole($request->input('role'));

        return redirect()->route('users.index')->with('success', 'Usuario creado correctamente');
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
    public function edit(string $id)
    {
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id_usuario)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id_usuario.',id_usuario',
            'estado' => 'required|in:activo,inactivo',
            'role' => 'required|exists:roles,name' // <-- asegúrate de validar el rol
        ]);

        $user = User::findOrFail($id_usuario);
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->estado = $request->input('estado');
        
        // Actualizar contraseña solo si se proporcionó
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        
        $user->save();

        // Actualizar el rol
        if ($request->filled('role')) {
            $user->syncRoles([$request->input('role')]);
        }

        return redirect('/users')->with('success', 'Usuario actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
