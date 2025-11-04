<?php

namespace App\Http\Controllers;

use App\Models\Videojuego;
use App\Models\Desarrollador;
use Illuminate\Http\Request;

class VideojuegoController extends Controller
{
    public function index()
    {
        // Cargar videojuegos con su desarrollador asociado
        $videojuegos = Videojuego::with('desarrollador')->get();

        // Se envía también la lista para el <select> en el componente create/edit
        $desarrolladores = Desarrollador::all();

        return view('videojuegos.index', compact('videojuegos', 'desarrolladores'));
    }
        public function create()
    {
        $desarrolladores = Desarrollador::all();
            return view('components.videojuegos.create', compact('desarrolladores'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo' => 'required',
            'plataforma' => 'required',
            'precio' => 'required|numeric',
            'stock' => 'required|integer',
            'desarrollador_id' => 'required',
            'imagen' => 'nullable|image'
        ]);

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('imagenes', 'public');
        }

        Videojuego::create($data);

        return redirect()->route('videojuegos.index')
                         ->with('success', 'Videojuego creado correctamente.');
    }

    public function update(Request $request, Videojuego $videojuego)
    {
        $data = $request->validate([
            'titulo' => 'required',
            'plataforma' => 'required',
            'precio' => 'required|numeric',
            'stock' => 'required|integer',
            'desarrollador_id' => 'required',
            'imagen' => 'nullable|image'
        ]);

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('imagenes', 'public');
        }

        $videojuego->update($data);

        return redirect()->route('videojuegos.index')
                         ->with('success', 'Videojuego actualizado correctamente.');
    }

    public function destroy(Videojuego $videojuego)
    {
        $videojuego->delete();

        return redirect()->route('videojuegos.index')
                         ->with('success', 'Videojuego eliminado correctamente.');
    }
}
