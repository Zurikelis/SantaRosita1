<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paciente;
use App\Models\User;

class PacienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {    $pacientes = Paciente::with('user')->paginate(10);

    // Obtener IDs de usuarios ya registrados como pacientes
    $usuariosYaAsignados = Paciente::pluck('id_usuario')->toArray();

    // Filtrar solo usuarios que NO están en la tabla pacientes
    $usuarios = User::whereNotIn('id_usuario', $usuariosYaAsignados)->get();

    return view('Pacientes.Pacientes')->with([
        'listapacientes' => $pacientes,
        'usuarios' => $usuarios
    ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
           //
        $usuarios = User::all();
        return view('Pacientes.crear', compact('usuarios'));
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $Paciente = new Paciente();
        $Paciente->id_paciente=$request->input('id_paciente');
        $Paciente->id_usuario=$request->input('id_usuario');
        $Paciente->birth_date=$request->input('birth_date');
        $Paciente->gender=$request->input('gender');
        $Paciente->save();
        return redirect('/pacientes')->with('success', 'Paciente creado correctamente');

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
        $paciente = Paciente::findOrFail($id);
        $usuarios = User::all();
        return view('Pacientes.editar', compact('paciente', 'usuarios'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $idpaciente)
    {
        $Paciente = Paciente::findOrFail($request->id_pacientee);
        $Paciente->id_usuario = $request->id_usuario; // <-- Cambia aquí
        $Paciente->birth_date = $request->birth_datee;
        $Paciente->gender = $request->gendere;
        $Paciente->save();
        return redirect('/pacientes')->with('success', 'Paciente actualizado correctamente');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function reportePacientes(Request $request)
    {
        $query = \App\Models\Paciente::with('user');
        if ($request->nombre) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%'.$request->nombre.'%');
            });
        }
        if ($request->fecha_nacimiento) {
            $query->whereDate('birth_date', $request->fecha_nacimiento);
        }
        if ($request->genero) {
            $query->where('gender', $request->genero);
        }
        $listapacientes = $query->get();
        return view('reportelistapacientes.listapacientes', compact('listapacientes'));
    }
}
