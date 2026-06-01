<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Deporte;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    public function index()
    {
        $equipos = Equipo::with('deporte')->get();
        return view('equipos.index', compact('equipos'));
    }

    public function show($id)
    {
        $equipo = Equipo::with('deporte')->findOrFail($id);
        return view('equipos.show', compact('equipo'));
    }

    public function galeria(Request $request)
    {
        $deportes      = Deporte::orderBy('nombre')->get();
        $deporteActual = $request->query('deporte');
        $query = Equipo::with('deporte');
        if ($deporteActual) {
            $query->where('id_deporte', $deporteActual);
        }
        $equipos = $query->get();
        return view('equipos.galeria', compact('equipos', 'deportes', 'deporteActual'));
    }

    public function create()
    {
        $deportes = Deporte::orderBy('nombre')->get();
        return view('equipos.create', compact('deportes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'           => 'required|string|min:2|max:100',
            'ciudad'           => 'required|string|min:2|max:100',
            'fundacion'        => 'required|integer|min:1800|max:' . date('Y'),
            'precio_membresia' => 'required|numeric|min:0',
            'id_deporte'       => 'required|exists:deportes,id_deporte',
            'escudo'           => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ], [
            'nombre.required'           => 'El nombre es obligatorio.',
            'nombre.min'                => 'El nombre debe tener al menos 2 caracteres.',
            'ciudad.required'           => 'La ciudad es obligatoria.',
            'fundacion.required'        => 'El año de fundación es obligatorio.',
            'fundacion.integer'         => 'El año de fundación debe ser un número entero.',
            'fundacion.min'             => 'El año de fundación no puede ser menor a 1800.',
            'fundacion.max'             => 'El año de fundación no puede ser mayor al año actual.',
            'precio_membresia.required' => 'El precio de membresía es obligatorio.',
            'precio_membresia.numeric'  => 'El precio debe ser un valor numérico.',
            'precio_membresia.min'      => 'El precio no puede ser negativo.',
            'id_deporte.required'       => 'Debe seleccionar un deporte.',
            'id_deporte.exists'         => 'El deporte seleccionado no existe.',
            'escudo.image'              => 'El archivo debe ser una imagen.',
            'escudo.mimes'              => 'Solo se permiten imágenes jpg, jpeg, png o gif.',
            'escudo.max'                => 'La imagen no puede superar 2MB.',
        ]);

        $datos = $request->only('nombre', 'ciudad', 'fundacion', 'precio_membresia', 'id_deporte');

        if ($request->hasFile('escudo')) {
            $archivo = $request->file('escudo');
            $nombre  = time() . '_' . $archivo->getClientOriginalName();
            $archivo->move(public_path('img/equipos'), $nombre);
            $datos['escudo'] = $nombre;
        }

        Equipo::create($datos);
        return redirect()->route('equipos.index')->with('success', 'Equipo creado correctamente.');
    }

    public function edit($id)
    {
        $equipo   = Equipo::findOrFail($id);
        $deportes = Deporte::orderBy('nombre')->get();
        return view('equipos.edit', compact('equipo', 'deportes'));
    }

    public function update(Request $request, $id)
    {
        $equipo = Equipo::findOrFail($id);

        $request->validate([
            'nombre'           => 'required|string|min:2|max:100',
            'ciudad'           => 'required|string|min:2|max:100',
            'fundacion'        => 'required|integer|min:1800|max:' . date('Y'),
            'precio_membresia' => 'required|numeric|min:0',
            'id_deporte'       => 'required|exists:deportes,id_deporte',
            'escudo'           => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ], [
            'nombre.required'           => 'El nombre es obligatorio.',
            'ciudad.required'           => 'La ciudad es obligatoria.',
            'fundacion.required'        => 'El año de fundación es obligatorio.',
            'fundacion.integer'         => 'El año debe ser un número entero.',
            'precio_membresia.required' => 'El precio de membresía es obligatorio.',
            'precio_membresia.numeric'  => 'El precio debe ser un valor numérico.',
            'id_deporte.required'       => 'Debe seleccionar un deporte.',
            'escudo.image'              => 'El archivo debe ser una imagen.',
            'escudo.mimes'              => 'Solo se permiten imágenes jpg, jpeg, png o gif.',
            'escudo.max'                => 'La imagen no puede superar 2MB.',
        ]);

        $datos = $request->only('nombre', 'ciudad', 'fundacion', 'precio_membresia', 'id_deporte');

        if ($request->hasFile('escudo')) {
            // Eliminar escudo anterior
            if ($equipo->escudo && file_exists(public_path('img/equipos/' . $equipo->escudo))) {
                unlink(public_path('img/equipos/' . $equipo->escudo));
            }
            $archivo = $request->file('escudo');
            $nombre  = time() . '_' . $archivo->getClientOriginalName();
            $archivo->move(public_path('img/equipos'), $nombre);
            $datos['escudo'] = $nombre;
        }

        $equipo->update($datos);
        return redirect()->route('equipos.index')->with('success', 'Equipo actualizado correctamente.');
    }

    public function destroy($id)
    {
        $equipo = Equipo::findOrFail($id);
        if ($equipo->escudo && file_exists(public_path('img/equipos/' . $equipo->escudo))) {
            unlink(public_path('img/equipos/' . $equipo->escudo));
        }
        $equipo->delete();
        return redirect()->route('equipos.index')->with('success', 'Equipo eliminado correctamente.');
    }
}
