<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enfermedad;

class EnfermedadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $enfermedades = Enfermedad::paginate(10); // <-- paginación
        return view('Enfermedades.enfermedad')->with('listadoEnfermedades', $enfermedades);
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
        $enfermedad = new Enfermedad();
        $enfermedad->name = $request->input('name');
        $enfermedad->description = $request->input('description');
        $enfermedad->save();

        return redirect('/enfermedades')->with('success', 'Enfermedad creada correctamente');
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
    public function update(Request $request, string $id_enfermedad)
    {
        $enfermedad = Enfermedad::findOrFail($id_enfermedad);
        $enfermedad->name = $request->input('name');
        $enfermedad->description = $request->input('description');
        $enfermedad->save();

        return redirect('/enfermedades')->with('success', 'Enfermedad actualizada correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Display a listing of the resource.
     */
    public function historial(Request $request)
    {
        $query = \App\Models\Enfermedad::query();

        // Filtro por nombre
        if ($request->nombre) {
            $query->where('name', 'like', '%'.$request->nombre.'%');
        }
        // Filtro por fecha de creación
        if ($request->fecha) {
            $query->whereDate('created_at', $request->fecha);
        }

        $enfermedades = $query->get();

        return view('reporteshistorialenfermedades.historialenfermedades', compact('enfermedades'));
    }
}
