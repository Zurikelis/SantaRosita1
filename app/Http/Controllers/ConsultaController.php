<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cita;
use App\Models\Consulta;
use App\Models\Paciente;
use App\Models\Doctor;
use App\Models\User;
use App\Models\Enfermedad;
use App\Models\Medicamento;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ConsultaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
        $consultas = Consulta::with(['cita', 'enfermedad', 'doctor.user'])
            ->orderBy('consultation_date', 'desc')
            ->paginate(10); // <-- paginación

        $citas = Cita::where('status', 'scheduled')
            ->whereDoesntHave('consultas')
            ->with(['paciente.user', 'doctor.user'])
            ->get();

        $enfermedades = Enfermedad::all();
        $doctores = Doctor::with('user')->get();

        return view('consultas.consultas', compact('consultas', 'citas', 'enfermedades', 'doctores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $citas = Cita::where('status', 'scheduled')
            ->whereDoesntHave('consultas')
            ->with(['paciente.user', 'doctor.user'])
            ->get();

        $enfermedades = Enfermedad::all();
        $doctores = Doctor::with('user')->get();

        return view('consultas.consultas', compact('citas', 'enfermedades', 'doctores'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_cita' => 'required|exists:citas,id_cita',
            'id_enfermedad' => 'required|exists:enfermedads,id_enfermedad',
            'id_doctor' => 'required|exists:doctors,id_doctor',
            'diagnosis' => 'required|string',
            'consultation_date' => 'required|date',
            'medicamentos' => 'sometimes|array',
            'medicamentos.*.id' => 'required|exists:medicamentos,id_medicamento',
            'medicamentos.*.quantity' => 'required|integer|min:1',
        ]);

        // Verificar que el doctor coincide con la cita
        $cita = Cita::find($request->id_cita);
        if($cita->id_doctor != $request->id_doctor) {
            return back()->withErrors([
                'id_doctor' => 'El doctor asignado no coincide con la cita seleccionada'
            ])->withInput();
        }

        // Validación y creación de la consulta
        $consulta = new Consulta();
        $consulta->id_cita = $request->input('id_cita');
        $consulta->id_enfermedad = $request->input('id_enfermedad');
        $consulta->id_doctor = $request->input('id_doctor');
        $consulta->diagnosis = $request->input('diagnosis');
        $consulta->consultation_date = $request->input('consultation_date');
        $consulta->save();

        // Obtener el paciente desde la cita
        $cita = \App\Models\Cita::find($consulta->id_cita);
        $id_paciente = $cita ? $cita->id_paciente : null;

        // Crear el historial clínico solo si hay paciente
        if ($id_paciente) {
            \App\Models\HistorialClinico::create([
                'id_paciente' => $id_paciente,
                'id_consulta' => $consulta->id_consulta,
                'registration_date' => now()
            ]);
        }

        // Guardar medicamentos recetados
        if($request->has('medicamentos')) {
            foreach($request->medicamentos as $medicamento) {
                $consulta->medicamentos()->attach($medicamento['id'], [
                    'quantity' => $medicamento['quantity']
                ]);
                
                // Actualizar stock
                $med = Medicamento::find($medicamento['id']);
                $med->quantity -= $medicamento['quantity'];
                $med->save();
            }
        }

        // Actualizar estado de la cita
        $cita->status = 'completed';
        $cita->save();

        return redirect('/consultas')->with('success', 'Consulta y historial clínico registrados correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Consulta $consulta)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $consulta = Consulta::with(['cita', 'enfermedad', 'doctor.user', 'medicamentos'])->findOrFail($id);
        $enfermedades = Enfermedad::all();
        
        return response()->json($consulta);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id_consulta)
    {
        $request->validate([
            'id_enfermedad' => 'required|exists:enfermedads,id_enfermedad',
            'diagnosis' => 'required|string',
            'consultation_date' => 'required|date',
        ]);

        $consulta = Consulta::findOrFail($id_consulta);
        $cita = $consulta->cita;

        // Verificar que no se cambió el doctor
        if($request->id_doctor != $cita->id_doctor) {
            return back()->withErrors([
                'id_doctor' => 'No puedes cambiar el doctor asignado a la cita'
            ]);
        }

        $consulta->update([
            'id_enfermedad' => $request->id_enfermedad,
            'diagnosis' => $request->diagnosis,
            'consultation_date' => $request->consultation_date,
        ]);

        return redirect('/consultas')->with('success', 'Consulta actualizada correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Consulta $consulta)
    {
        //
    }
    
    /**
     * Obtener los medicamentos de una consulta específica
     */
    public function getMedicamentos($id)
    {
        $consulta = Consulta::with('medicamentos')->findOrFail($id);
        
        return response()->json([
            'medicamentos' => $consulta->medicamentos->map(function($med) {
                return [
                    'id' => $med->id_medicamento,
                    'name' => $med->name,
                    'presentation' => $med->presentation,
                    'quantity' => $med->quantity, // Stock actual
                    'pivot' => [
                        'quantity' => $med->pivot->quantity // Cantidad recetada
                    ]
                ];
            })
        ]);
    }
}