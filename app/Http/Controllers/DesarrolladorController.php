<?php

namespace App\Http\Controllers;

use App\Models\Desarrollador;
use Illuminate\Http\Request;

class DesarrolladorController extends Controller
{
    // Mostrar todos los desarrolladores
    public function index()
    {
        $desarrolladores = Desarrollador::all();
        return view('desarrolladores.index', compact('desarrolladores'));
    }

    // Formulario para crear un nuevo desarrollador
    public function create()
    {
        return view('components.desarrolladores.create');
    }

    // Guardar nuevo desarrollador
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'pais'   => 'required'
        ]);

        Desarrollador::create([
            'nombre' => $request->nombre,
            'pais'   => $request->pais
        ]);

        return redirect()->route('desarrolladores.index')
                         ->with('success', 'Desarrollador creado correctamente.');
    }

    // Formulario para editar un desarrollador
// Formulario para editar un desarrollador
public function edit(Desarrollador $desarrollador)
{
    return view('desarrolladores.edit', compact('desarrollador'));
}

// Actualizar desarrollador
public function update(Request $request, Desarrollador $desarrollador)
{
    $request->validate([
        'nombre' => 'required',
        'pais'   => 'required'
    ]);

    $desarrollador->update($request->only('nombre', 'pais'));

    return redirect()->route('desarrolladores.index')
                     ->with('success', 'Desarrollador actualizado exitosamente.');
}


    // Eliminar desarrollador
    public function destroy(Desarrollador $desarrollador)
    {
        $desarrollador->delete();

        return redirect()->route('desarrolladores.index')
                         ->with('success', 'Desarrollador eliminado correctamente.');
    }
}
