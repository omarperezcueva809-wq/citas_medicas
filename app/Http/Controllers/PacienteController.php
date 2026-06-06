<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use Illuminate\Http\Request;

class PacienteController extends Controller
{
    public function index(Request $request)
    {
        $query = Paciente::query();

        // 🔍 BÚSQUEDA SEGURA
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('apellido', 'like', "%{$search}%")
                  ->orWhere('dni', 'like', "%{$search}%")
                  ->orWhere('telefono', 'like', "%{$search}%");
            });
        }

        // 📊 LISTADO ORDENADO + PAGINADO
        $pacientes = $query->latest()->paginate(10);

        return view('pacientes.index', compact('pacientes'));
    }

    public function create()
    {
        return view('pacientes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|max:100',
            'apellido' => 'required|max:100',
            'fecha_nacimiento' => 'required|date',
            'genero' => 'required',
            'telefono' => 'required|max:20',
            'direccion' => 'required|max:255'
        ]);

        Paciente::create($data);

        return redirect()
            ->route('pacientes.index')
            ->with('success', 'Paciente registrado correctamente');
    }

    public function show(Paciente $paciente)
    {
        return view('pacientes.show', compact('paciente'));
    }

    public function edit(Paciente $paciente)
    {
        return view('pacientes.edit', compact('paciente'));
    }

    public function update(Request $request, Paciente $paciente)
    {
        $data = $request->validate([
            'nombre' => 'required|max:100',
            'apellido' => 'required|max:100',
            'fecha_nacimiento' => 'required|date',
            'genero' => 'required',
            'telefono' => 'required|max:20',
            'direccion' => 'required|max:255'
        ]);

        $paciente->update($data);

        return redirect()
            ->route('pacientes.index')
            ->with('success', 'Paciente actualizado correctamente');
    }

    public function destroy(Paciente $paciente)
    {
        $paciente->delete();

        return redirect()
            ->route('pacientes.index')
            ->with('success', 'Paciente eliminado correctamente');
    }
}