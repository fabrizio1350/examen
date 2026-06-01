<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\Equipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarritoController extends Controller
{
    private function obtenerCarrito(): array
    {
        $items = Carrito::with('equipo')
            ->where('user_id', Auth::id())
            ->get();

        $equipos = [];
        $total   = 0;

        foreach ($items as $item) {
            if ($item->equipo) {
                $subtotal  = $item->equipo->precio_membresia * $item->cantidad;
                $total    += $subtotal;
                $equipos[] = [
                    'equipo'   => $item->equipo,
                    'cantidad' => $item->cantidad,
                    'subtotal' => $subtotal,
                ];
            }
        }

        return compact('equipos', 'total');
    }

    public function index()
    {
        $datos   = $this->obtenerCarrito();
        $equipos = $datos['equipos'];
        $total   = $datos['total'];
        return view('carrito.index', compact('equipos', 'total'));
    }

    public function agregar($id)
    {
        $equipo = Equipo::findOrFail($id);

        $item = Carrito::firstOrNew([
            'user_id'   => Auth::id(),
            'id_equipo' => $id,
        ]);

        $item->cantidad = $item->exists ? $item->cantidad + 1 : 1;
        $item->save();

        return back()->with('success', 'Membresía de ' . $equipo->nombre . ' agregada al carrito.');
    }

    public function quitar($id)
    {
        $item = Carrito::where('user_id', Auth::id())
                       ->where('id_equipo', $id)
                       ->first();

        if ($item) {
            if ($item->cantidad > 1) {
                $item->decrement('cantidad');
            } else {
                $item->delete();
            }
        }

        return back()->with('info', 'Carrito actualizado.');
    }

    public function vaciar()
    {
        Carrito::where('user_id', Auth::id())->delete();
        return back()->with('info', 'El carrito ha sido vaciado.');
    }

    public function confirmar()
    {
        $datos   = $this->obtenerCarrito();
        $equipos = $datos['equipos'];
        $total   = $datos['total'];

        if (empty($equipos)) {
            return redirect()->route('carrito.index')
                             ->with('error', 'Tu carrito está vacío.');
        }

        $usuario = Auth::user();
        $fecha   = now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY');

        return view('carrito.confirmacion', compact('equipos', 'total', 'usuario', 'fecha'));
    }
}
