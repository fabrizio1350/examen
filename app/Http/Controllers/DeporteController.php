<?php

namespace App\Http\Controllers;

use App\Models\Deporte;
use Illuminate\Http\Request;

class DeporteController extends Controller
{
    public function index()
    {
        $deportes = Deporte::withCount('equipos')->get();
        return view('deportes.index', compact('deportes'));
    }

    public function create()
    {
        return view('deportes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'      => 'required|string|min:2|max:100',
            'descripcion' => 'required|string|min:5|max:255',
        ], [
            'nombre.required'      => 'El nombre es obligatorio.',
            'nombre.min'           => 'El nombre debe tener al menos 2 caracteres.',
            'nombre.max'           => 'El nombre no puede superar 100 caracteres.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'descripcion.min'      => 'La descripción debe tener al menos 5 caracteres.',
            'descripcion.max'      => 'La descripción no puede superar 255 caracteres.',
        ]);

        Deporte::create($request->only('nombre', 'descripcion'));
        return redirect()->route('deportes.index')->with('success', 'Deporte creado correctamente.');
    }

    public function edit($id)
    {
        $deporte = Deporte::findOrFail($id);
        return view('deportes.edit', compact('deporte'));
    }

    public function update(Request $request, $id)
    {
        $deporte = Deporte::findOrFail($id);

        $request->validate([
            'nombre'      => 'required|string|min:2|max:100',
            'descripcion' => 'required|string|min:5|max:255',
        ], [
            'nombre.required'      => 'El nombre es obligatorio.',
            'nombre.min'           => 'El nombre debe tener al menos 2 caracteres.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'descripcion.min'      => 'La descripción debe tener al menos 5 caracteres.',
        ]);

        $deporte->update($request->only('nombre', 'descripcion'));
        return redirect()->route('deportes.index')->with('success', 'Deporte actualizado correctamente.');
    }

    public function destroy($id)
    {
        $deporte = Deporte::findOrFail($id);
        $deporte->delete();
        return redirect()->route('deportes.index')->with('success', 'Deporte eliminado correctamente.');
    }
}
