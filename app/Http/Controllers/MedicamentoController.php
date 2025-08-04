<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicamento;

class MedicamentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $medicamentos = Medicamento::paginate(10); // <-- paginación
        return view('medicamentos.medicamentos', compact('medicamentos'));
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
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'required|string',
            'quantity' => 'required|integer|min:0'
        ]);

        Medicamento::create($validated);

        return redirect()->route('medicamentos.index')
                         ->with('success', 'Medicamento creado correctamente');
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
    public function update(Request $request, string $id)
    {
         $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'required|string',
            'quantity' => 'required|integer|min:0'
        ]);

        $medicamento = Medicamento::findOrFail($id);
        $medicamento->update($validated);

        return redirect()->route('medicamentos.index')
                         ->with('success', 'Medicamento actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
