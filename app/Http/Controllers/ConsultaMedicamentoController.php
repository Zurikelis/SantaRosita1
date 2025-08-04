<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ConsultaMedicamentos; 
use App\Models\Consulta;
use App\Models\Medicamento;

class ConsultaMedicamentoController extends Controller
{
    public function index()
    {
        $relaciones = ConsultaMedicamentos::with(['consulta', 'medicamento'])->get();
        $consultas = Consulta::all();
        $medicamentos = Medicamento::all();

        return view('consultasmedicamentos.consultasmedicamentos', [
            'listadoRelaciones' => $relaciones,
            'consultas' => $consultas,
            'medicamentos' => $medicamentos
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_consulta' => 'required|exists:consultas,id_consulta',
            'id_medicamento' => 'required|exists:medicamentos,id_medicamento',
            'quantity' => 'required|integer|min:1'
        ]);

        $relacion = new ConsultaMedicamentos();
        $relacion->id_consulta = $request->input('id_consulta');
        $relacion->id_medicamento = $request->input('id_medicamento');
        $relacion->quantity = $request->input('quantity');
        $relacion->dosis = $request->input('dosis');
        $relacion->frecuencia = $request->input('frecuencia');
        $relacion->duracion = $request->input('duracion');
        $relacion->instrucciones = $request->input('instrucciones');
        $relacion->save();

        return redirect('/consultamedicamentos')->with('success', 'Relación creada correctamente');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_consulta' => 'required|exists:consultas,id_consulta',
            'id_medicamento' => 'required|exists:medicamentos,id_medicamento',
            'quantity' => 'required|integer|min:1'
        ]);

        $relacion = ConsultaMedicamentos::findOrFail($id);
        $relacion->id_consulta = $request->input('id_consulta');
        $relacion->id_medicamento = $request->input('id_medicamento');
        $relacion->quantity = $request->input('quantity');
        $relacion->dosis = $request->input('dosis');
        $relacion->frecuencia = $request->input('frecuencia');
        $relacion->duracion = $request->input('duracion');
        $relacion->instrucciones = $request->input('instrucciones');
        $relacion->save();

        return redirect('/consultamedicamentos')->with('success', 'Relación actualizada correctamente');
    }

    public function destroy($id)
    {
    }

    public function reporte(Request $request)
    {
        $query = \App\Models\Medicamento::query();

        if ($request->nombre) {
            $query->where('name', 'like', '%'.$request->nombre.'%');
        }
        if ($request->estado == 'disponible') {
            $query->where('quantity', '>', 0);
        }
        if ($request->estado == 'agotado') {
            $query->where('quantity', '<=', 0);
        }

        $medicamentos = $query->get();

        return view('Reportemedicamentosrecetados.medicamentosreceptados', compact('medicamentos'));
    }
}
