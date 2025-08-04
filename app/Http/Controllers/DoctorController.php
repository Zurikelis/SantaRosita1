<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\User;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $doctores = Doctor::with('user')->paginate(10); // <-- paginación
        $usuariosDoctor = \App\Models\User::role('Doctor')->get();
        return view('Doctores.Doctores', [
            'listadoDoctores' => $doctores,
            'usuariosDoctor' => $usuariosDoctor
        ]);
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
       $doctor = new Doctor();
        $doctor->id_doctor = $request->input('id_doctor');
        $doctor->id_usuario = $request->input('id_usuario');
        $doctor->especialty = $request->input('especialty');
        $doctor->save();

        return redirect('/doctores')->with('success', 'Doctor creado correctamente');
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
    public function update(Request $request, string $iddoctor)
    {
         $doctor = Doctor::findOrFail($iddoctor);
        $doctor->id_doctor = $request->input('id_doctor');
        $doctor->id_usuario = $request->input('id_usuario');
        $doctor->especialty = $request->input('especialty');
        $doctor->save();

        return redirect('/doctores')->with('success', 'Doctor actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
