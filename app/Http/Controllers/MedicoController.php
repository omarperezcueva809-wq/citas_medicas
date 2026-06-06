<?php

namespace App\Http\Controllers;

use App\Models\Medico;
use Illuminate\Http\Request;

class MedicoController extends Controller
{
    public function index()
    {
        $medicos = Medico::latest()->paginate(10);

        return view('medicos.index', compact('medicos'));
    }

    public function create()
    {
        return view('medicos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:100',
            'apellido' => 'required|max:100',
            'especialidad' => 'required|max:100',
            'telefono' => 'required|max:20',
            'email' => 'required|email|unique:medicos,email',
            'licencia_medica' => 'required|unique:medicos,licencia_medica',
            'anios_experiencia' => 'required|integer|min:0'
        ]);

        Medico::create($request->all());

        return redirect()
            ->route('medicos.index')
            ->with('success', 'Médico registrado correctamente');
    }

    public function show(Medico $medico)
    {
        return view('medicos.show', compact('medico'));
    }

    public function edit(Medico $medico)
    {
        return view('medicos.edit', compact('medico'));
    }

    public function update(Request $request, Medico $medico)
    {
        $request->validate([
            'nombre' => 'required|max:100',
            'apellido' => 'required|max:100',
            'especialidad' => 'required|max:100',
            'telefono' => 'required|max:20',
            'email' => 'required|email|unique:medicos,email,' . $medico->id,
            'licencia_medica' => 'required|unique:medicos,licencia_medica,' . $medico->id,
            'anios_experiencia' => 'required|integer|min:0'
        ]);

        $medico->update($request->all());

        return redirect()
            ->route('medicos.index')
            ->with('success', 'Médico actualizado correctamente');
    }

    public function destroy(Medico $medico)
    {
        $medico->delete();

        return redirect()
            ->route('medicos.index')
            ->with('success', 'Médico eliminado correctamente');
    }
}