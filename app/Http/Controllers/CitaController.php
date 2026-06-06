<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Paciente;
use App\Models\Medico;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    /**
     * Mostrar todas las citas.
     */
    public function index()
    {
        $citas = Cita::with(['paciente', 'medico'])->latest()->paginate(10);

        return view('citas.index', compact('citas'));
    }

    /**
     * Formulario de creación.
     */
    public function create()
    {
        $pacientes = Paciente::all();
        $medicos = Medico::all();

        return view('citas.create', compact('pacientes', 'medicos'));
    }

    /**
     * Guardar cita.
     */
    public function store(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date',
            'motivo' => 'required|string|max:255',
            'paciente_id' => 'required|exists:pacientes,id',
            'medico_id' => 'required|exists:medicos,id',
            'estado' => 'required|string',
            'sala' => 'required|string|max:50',
            'observaciones' => 'nullable|string'
        ]);

        Cita::create($request->all());

        return redirect()
            ->route('citas.index')
            ->with('success', 'Cita registrada correctamente.');
    }

    /**
     * Mostrar una cita.
     */
    public function show(Cita $cita)
    {
        $cita->load(['paciente', 'medico']);

        return view('citas.show', compact('cita'));
    }

    /**
     * Formulario de edición.
     */
    public function edit(Cita $cita)
    {
        $pacientes = Paciente::all();
        $medicos = Medico::all();

        return view('citas.edit', compact(
            'cita',
            'pacientes',
            'medicos'
        ));
    }

    /**
     * Actualizar cita.
     */
    public function update(Request $request, Cita $cita)
    {
        $request->validate([
            'fecha' => 'required|date',
            'motivo' => 'required|string|max:255',
            'paciente_id' => 'required|exists:pacientes,id',
            'medico_id' => 'required|exists:medicos,id',
            'estado' => 'required|string',
            'sala' => 'required|string|max:50',
            'observaciones' => 'nullable|string'
        ]);

        $cita->update($request->all());

        return redirect()
            ->route('citas.index')
            ->with('success', 'Cita actualizada correctamente.');
    }

    /**
     * Eliminar cita.
     */
    public function destroy(Cita $cita)
    {
        $cita->delete();

        return redirect()
            ->route('citas.index')
            ->with('success', 'Cita eliminada correctamente.');
    }
}