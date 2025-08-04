<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = \Spatie\Permission\Models\Role::paginate(10); // <-- paginación
        $permisos = \Spatie\Permission\Models\Permission::all();
        return view('rol.rol', compact('roles', 'permisos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name|max:255'
        ]);

        $rol = Role::create(['name' => $request->input('name'), 'guard_name' => 'web']);

        if ($request->has('permisos')) {
            $rol->syncPermissions($request->input('permisos'));
        }

        return redirect('/roles')->with('success', 'Rol creado correctamente');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:roles,name,'.$id.',id|max:255'
        ]);

        $rol = Role::findOrFail($id);
        $rol->name = $request->input('name');
        $rol->save();

        if ($request->has('permisos')) {
            $rol->syncPermissions($request->input('permisos'));
        } else {
            $rol->syncPermissions([]); // Quita todos los permisos si no se selecciona ninguno
        }

        return redirect('/roles')->with('success', 'Rol actualizado correctamente');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $rol = Role::findOrFail($id);
        $rol->delete();

        return redirect('/roles')->with('success', 'Rol eliminado correctamente');
    }
}
