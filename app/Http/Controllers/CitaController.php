<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cita;
use App\Models\Consulta;
use App\Models\Paciente;
use App\Models\Doctor;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CitaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        // Actualizar estado de citas vencidas sin consulta
        Cita::where('status', 'scheduled')
            ->where('appointment_date', '<', now()->subMinutes(30))
            ->whereDoesntHave('consultas')
            ->update(['status' => 'canceled']);

        // Inicializar variables
        $listadoCitas = collect();
        $pacientes = collect();
        $doctores = collect();

        // Obtener citas según rol del usuario
        if ($user->hasRole('Paciente')) {
            $paciente = Paciente::where('id_usuario', $user->id_usuario)->first();
            if ($paciente) {
                $listadoCitas = Cita::where('id_paciente', $paciente->id_paciente)->paginate(10); // <-- paginación
            }
            $pacientes = Paciente::with('user')->get();
            $doctores = Doctor::with('user')->get();
        } elseif ($user->hasRole('Doctor')) {
            $doctor = Doctor::where('id_usuario', $user->id_usuario)->first();
            if ($doctor) {
                $listadoCitas = Cita::where('id_doctor', $doctor->id_doctor)->paginate(10); // <-- paginación
            }
            $pacientes = Paciente::with('user')->get();
            $doctores = Doctor::with('user')->where('id_doctor', $doctor->id_doctor)->get();
        } else {
            // Admin, RH, etc.
            $listadoCitas = Cita::paginate(10); // <-- paginación
            $pacientes = Paciente::with('user')->get();
            $doctores = Doctor::with('user')->get();
        }

        return view('citas.citas', compact('listadoCitas', 'pacientes', 'doctores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $doctores = Doctor::with('user')->get();
        return view('citas.create', compact('doctores'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_paciente' => 'required|different:id_doctor',
            'id_doctor' => 'required',
            'appointment_date' => [
                'required',
                'date',
                'after:now',
                function ($attribute, $value, $fail) {
                    try {
                        $date = Carbon::createFromFormat('Y-m-d\TH:i', $value);
                        if (!in_array($date->format('i'), ['00', '30'])) {
                            $fail('La hora debe estar en intervalos de 30 minutos (ej: 08:00, 08:30).');
                        }
                    } catch (\Exception $e) {
                        $fail('Formato de fecha inválido.');
                    }
                }
            ],
        ]);

        $appointmentDate = Carbon::createFromFormat('Y-m-d\TH:i', $request->appointment_date);
        $start = $appointmentDate;
        $end = $appointmentDate->copy()->addMinutes(30);

        $conflicto = function($campo, $valor) use ($start, $end) {
            return Cita::where($campo, $valor)
                ->where('status', 'scheduled')
                ->where(function($query) use ($start, $end) {
                    $query->whereBetween('appointment_date', [$start, $end])
                          ->orWhereBetween(
                              DB::raw("DATE_ADD(appointment_date, INTERVAL 30 MINUTE)"),
                              [$start, $end]
                          )
                          ->orWhere(function($q) use ($start, $end) {
                              $q->where('appointment_date', '<=', $start)
                                ->where(DB::raw("DATE_ADD(appointment_date, INTERVAL 30 MINUTE)"), '>=', $end);
                          });
                })
                ->exists();
        };

        if ($conflicto('id_paciente', $request->id_paciente)) {
            return back()->withErrors(['appointment_date' => 'El paciente ya tiene una cita en ese horario.'])->withInput();
        }

        if ($conflicto('id_doctor', $request->id_doctor)) {
            return back()->withErrors(['appointment_date' => 'El doctor ya tiene una cita en ese horario.'])->withInput();
        }

        Cita::create([
            'id_paciente' => $request->id_paciente,
            'id_doctor' => $request->id_doctor,
            'appointment_date' => $appointmentDate->format('Y-m-d H:i:s'),
            'status' => 'scheduled',
        ]);

        return redirect('/citas')->with('success', 'Cita agendada correctamente');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id_cita)
    {
        $cita = Cita::findOrFail($id_cita);
        $user = auth()->user();

        try {
            $appointmentDate = Carbon::createFromFormat('Y-m-d\TH:i', $request->appointment_date);
        } catch (\Exception $e) {
            return back()->withErrors(['appointment_date' => 'Formato de fecha inválido.'])->withInput();
        }

        $request->validate([
            'id_paciente' => 'required|integer',
            'id_doctor' => 'required|integer',
            'status' => 'required|in:scheduled,completed,canceled',
            'appointment_date' => ['required'],
        ]);

        if ($user->hasRole('Doctor')) {
            $doctor = Doctor::where('id_usuario', $user->id_usuario)->first();
            if ($doctor && $cita->id_doctor != $doctor->id_doctor) {
                return back()->withErrors(['acceso' => 'No tienes permiso para modificar esta cita.'])->withInput();
            }
            $cita->update(['status' => $request->status]);
            return redirect('/citas')->with('success', 'Estado de cita actualizado');
        }

        $requiereValidacionFecha = $request->appointment_date !== $cita->appointment_date || $request->status === 'scheduled';

        if ($requiereValidacionFecha) {
            $start = $appointmentDate;
            $end = $appointmentDate->copy()->addMinutes(30);

            $conflicto = function($queryField, $id) use ($start, $end, $id_cita) {
                return Cita::where($queryField, $id)
                    ->where('id_cita', '!=', $id_cita)
                    ->where('status', 'scheduled')
                    ->where(function($query) use ($start, $end) {
                        $query->whereBetween('appointment_date', [$start, $end])
                              ->orWhereBetween(
                                  DB::raw("DATE_ADD(appointment_date, INTERVAL 30 MINUTE)"),
                                  [$start, $end]
                              )
                              ->orWhere(function($q) use ($start, $end) {
                                  $q->where('appointment_date', '<=', $start)
                                    ->whereRaw("DATE_ADD(appointment_date, INTERVAL 30 MINUTE) >= ?", [$end]);
                              });
                    })
                    ->exists();
            };

            if ($conflicto('id_paciente', $request->id_paciente)) {
                return back()->withErrors(['appointment_date' => 'El paciente ya tiene una cita en ese horario.'])->withInput();
            }

            if ($conflicto('id_doctor', $request->id_doctor)) {
                return back()->withErrors(['appointment_date' => 'El doctor ya tiene una cita en ese horario.'])->withInput();
            }
        }

        $cita->update([
            'id_paciente' => $request->id_paciente,
            'id_doctor' => $request->id_doctor,
            'appointment_date' => $appointmentDate->format('Y-m-d H:i:s'),
            'status' => $request->status,
        ]);

        return redirect('/citas')->with('success', 'Cita actualizada correctamente');
    }

    /**
     * Reporte de citas
     */
    public function reporte(Request $request)
    {
        return view('reportes.citas');
    }

    /**
     * Ver citas completadas
     */
    public function verCitas(Request $request)
    {
        $query = Cita::with(['paciente.user', 'doctor.user'])
            ->where('status', 'completed')
            ->whereMonth('appointment_date', now()->month)
            ->whereYear('appointment_date', now()->year);

        if ($request->paciente) {
            $query->whereHas('paciente.user', function($q) use ($request) {
                $q->where('name', 'like', '%'.$request->paciente.'%');
            });
        }
        if ($request->doctor) {
            $query->whereHas('doctor.user', function($q) use ($request) {
                $q->where('name', 'like', '%'.$request->doctor.'%');
            });
        }
        if ($request->especialidad) {
            $query->whereHas('doctor', function($q) use ($request) {
                $q->where('especialidad', $request->especialidad);
            });
        }
        if ($request->fecha) {
            $query->whereDate('appointment_date', $request->fecha);
        }

        $citas = $query->orderBy('appointment_date')->paginate(6);

        // Cálculo de estadísticas
        $totalCitas = Cita::where('status', 'completed')
            ->whereMonth('appointment_date', now()->month)
            ->whereYear('appointment_date', now()->year)
            ->count();

        $medicosParticipantes = Cita::where('status', 'completed')
            ->whereMonth('appointment_date', now()->month)
            ->whereYear('appointment_date', now()->year)
            ->distinct('id_doctor')
            ->count('id_doctor');

        $pacientesAtendidos = Cita::where('status', 'completed')
            ->whereMonth('appointment_date', now()->month)
            ->whereYear('appointment_date', now()->year)
            ->distinct('id_paciente')
            ->count('id_paciente');

        $totalProgramadas = Cita::whereMonth('appointment_date', now()->month)
            ->whereYear('appointment_date', now()->year)
            ->count();
        
        $tasaCumplimiento = $totalProgramadas > 0 
            ? round(($totalCitas / $totalProgramadas) * 100) 
            : 0;

        $especialidades = Cita::where('status', 'completed')
            ->whereMonth('appointment_date', now()->month)
            ->whereYear('appointment_date', now()->year)
            ->with('doctor')
            ->get()
            ->groupBy(function($cita) {
                return $cita->doctor && $cita->doctor->especialidad 
                    ? $cita->doctor->especialidad 
                    : 'Sin especialidad';
            })
            ->map(function($group) {
                return $group->count();
            });

        $doctores = Cita::whereMonth('appointment_date', now()->month)
            ->whereYear('appointment_date', now()->year)
            ->with('doctor.user')
            ->get()
            ->groupBy(function($cita) {
                return $cita->doctor && $cita->doctor->user
                    ? $cita->doctor->user->name
                    : 'Sin doctor';
            })
            ->map(function($group) {
                return $group->count();
            });

        return view('reportecitas.vercitas', compact(
            'totalCitas',
            'medicosParticipantes',
            'pacientesAtendidos',
            'tasaCumplimiento',
            'doctores',
            'citas'
        ));
    }
}
