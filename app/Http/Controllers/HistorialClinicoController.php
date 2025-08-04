<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HistorialClinico;
use App\Models\Paciente;
use App\Models\Consulta;
use App\Models\Cita;
use Carbon\Carbon;


class HistorialClinicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
           $user = auth()->user();
    $pacientes = Paciente::with('user')->get();
    $consultas = Consulta::all();
    $mensajeError = null;

    $historiales = HistorialClinico::with([
        'consulta.doctor.user',
        'paciente.user'
    ]);

    // Si el usuario es paciente, solo mostrar sus historiales
    if ($user->hasRole('Paciente')) {
        $paciente = $user->paciente;
        if (!$paciente) {
            return view('historialclinicos.historialclinicos', [
                'historiales' => collect(),
                'historialesFiltrados' => collect(),
                'pacientes' => $pacientes,
                'consultas' => $consultas,
                'mensajeError' => 'No se encontró un paciente asociado a este usuario.'
            ]);
        }
        $historiales = $historiales->where('id_paciente', $paciente->id_paciente);
    } else {
        // Si hay filtro por nombre de paciente
        if ($request->paciente) {
            $historiales = $historiales->whereHas('paciente.user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->paciente . '%');
            });
        }
    }

    // Filtro común por fecha
    if ($request->fecha) {
        $historiales = $historiales->whereDate('registration_date', $request->fecha);
    }

    // Usa paginación aquí
    $historialesFiltrados = $historiales->orderBy('registration_date', 'desc')->paginate(5);

    return view('historialclinicos.historialclinicos', [
        'historiales' => $historialesFiltrados,
        'historialesFiltrados' => $historialesFiltrados,
        'pacientes' => $pacientes,
        'consultas' => $consultas,
        'mensajeError' => $mensajeError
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
        
       $request->validate([
            'id_paciente' => 'required|exists:pacientes,id_paciente',
            'id_consulta' => 'required|exists:consultas,id_consulta',
            'registration_date' => 'required|date'
        ]);

        $historial = new HistorialClinico();
        $historial->id_paciente = $request->input('id_paciente');
        $historial->id_consulta = $request->input('id_consulta');
        $historial->registration_date = $request->input('registration_date');
        $historial->save();

        return redirect('/historial-clinico')->with('success', 'Historial clínico creado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
       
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
    public function update(Request $request, string $id)
    {
         $request->validate([
            'id_paciente' => 'required|exists:pacientes,id_paciente',
            'id_consulta' => 'required|exists:consultas,id_consulta',
            'registration_date' => 'required|date'
        ]);

        $historial = HistorialClinico::findOrFail($id);
        $historial->id_paciente = $request->input('id_paciente');
        $historial->id_consulta = $request->input('id_consulta');
        $historial->registration_date = $request->input('registration_date');
        $historial->save();

        return redirect('/historial-clinico')->with('success', 'Historial clínico actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Display the clinical history reports.
     */
 
}
