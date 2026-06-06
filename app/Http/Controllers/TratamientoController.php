<?php

namespace App\Http\Controllers;

use App\Models\Tratamiento;
use App\Models\Diagnostico;
use App\Models\Medico;
use Illuminate\Http\Request;

class TratamientoController extends Controller
{
    public function index()
    {
        $tratamientos = Tratamiento::with([
            'diagnostico',
            'medico'
        ])->latest()->paginate(10);

        return view('tratamientos.index', compact('tratamientos'));
    }

    public function create()
    {
        $diagnosticos = Diagnostico::all();
        $medicos = Medico::all();

        return view('tratamientos.create', compact(
            'diagnosticos',
            'medicos'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'descripcion' => 'required',
            'diagnostico_id' => 'required|exists:diagnosticos,id',
            'medico_id' => 'required|exists:medicos,id',
            'duracion' => 'required',
            'estado' => 'required',
            'frecuencia_administracion' => 'required'
        ]);

        Tratamiento::create($request->all());

        return redirect()
            ->route('tratamientos.index')
            ->with('success', 'Tratamiento registrado correctamente');
    }

    public function show(Tratamiento $tratamiento)
    {
        $tratamiento->load([
            'diagnostico',
            'medico',
            'medicamentos'
        ]);

        return view('tratamientos.show', compact('tratamiento'));
    }

    public function edit(Tratamiento $tratamiento)
    {
        $diagnosticos = Diagnostico::all();
        $medicos = Medico::all();

        return view('tratamientos.edit', compact(
            'tratamiento',
            'diagnosticos',
            'medicos'
        ));
    }

    public function update(Request $request, Tratamiento $tratamiento)
    {
        $request->validate([
            'nombre' => 'required',
            'descripcion' => 'required',
            'diagnostico_id' => 'required|exists:diagnosticos,id',
            'medico_id' => 'required|exists:medicos,id',
            'duracion' => 'required',
            'estado' => 'required',
            'frecuencia_administracion' => 'required'
        ]);

        $tratamiento->update($request->all());

        return redirect()
            ->route('tratamientos.index')
            ->with('success', 'Tratamiento actualizado correctamente');
    }

    public function destroy(Tratamiento $tratamiento)
    {
        $tratamiento->delete();

        return redirect()
            ->route('tratamientos.index')
            ->with('success', 'Tratamiento eliminado correctamente');
    }
}