{{-- resources/views/carrito/index.blade.php --}}
@extends('layouts.app')
@section('titulo', 'Mi Carrito')

@section('contenido')

<div class="page-header">
    <h1 class="page-title">Mi Carrito</h1>
    <a href="{{ route('equipos.galeria') }}" class="btn btn-ghost btn-sm">← Seguir explorando</a>
</div>

@if(empty($equipos))
    <div style="text-align:center;padding:5rem 2rem;background:var(--cream);
                border-radius:var(--radius-lg);border:1px dashed rgba(28,26,23,.12)">
        <p style="font-size:3rem;margin-bottom:1rem">🛒</p>
        <h3 style="font-family:var(--font-head);font-size:1.5rem;margin-bottom:.6rem;color:var(--ink)">
            Tu carrito está vacío
        </h3>
        <p style="color:var(--ink-soft);margin-bottom:1.8rem">
            Explora la galería y agrega membresías que te interesen.
        </p>
        <a href="{{ route('equipos.galeria') }}" class="btn btn-primary">Ver galería de equipos</a>
    </div>

@else
    <div style="display:grid;grid-template-columns:1fr 340px;gap:1.5rem;align-items:start"
         class="carrito-layout">

        <!-- Tabla de items -->
        <div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th style="width:72px">Escudo</th>
                            <th>Equipo</th>
                            <th>Membresía/mes</th>
                            <th style="text-align:center">Cantidad</th>
                            <th style="text-align:right">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($equipos as $item)
                        <tr>
                            <td>
                                @if($item['equipo']->escudo && file_exists(public_path('img/equipos/' . $item['equipo']->escudo)))
                                    <img src="{{ asset('img/equipos/' . $item['equipo']->escudo) }}"
                                         style="width:52px;height:52px;object-fit:cover;border-radius:8px;display:block">
                                @else
                                    <div style="width:52px;height:52px;background:var(--sand-dk);border-radius:8px;
                                                display:flex;align-items:center;justify-content:center;font-size:1.5rem">🛡</div>
                                @endif
                            </td>
                            <td>
                                <strong style="font-size:.95rem">{{ $item['equipo']->nombre }}</strong><br>
                                <span style="color:var(--ink-soft);font-size:.82rem">{{ $item['equipo']->ciudad }} · {{ $item['equipo']->deporte->nombre ?? '' }}</span>
                            </td>
                            <td style="color:var(--ink-soft);font-size:.9rem">
                                S/. {{ number_format($item['equipo']->precio_membresia, 2) }}
                            </td>
                            <td>
                                <div style="display:flex;align-items:center;justify-content:center;gap:.5rem">
                                    <form action="{{ route('carrito.quitar', $item['equipo']->id_equipo) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm"
                                                style="padding:.3rem .7rem;border-radius:6px;background:var(--sand-dk);
                                                       color:var(--ink);border:none;font-size:1rem;line-height:1;cursor:pointer">−</button>
                                    </form>

                                    <span style="font-weight:700;font-size:1rem;min-width:24px;text-align:center">
                                        {{ $item['cantidad'] }}
                                    </span>

                                    <form action="{{ route('carrito.agregar', $item['equipo']->id_equipo) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm"
                                                style="padding:.3rem .7rem;border-radius:6px;
                                                       background:var(--esm-lt);color:var(--esmeralda);
                                                       border:none;font-size:1rem;line-height:1;cursor:pointer">+</button>
                                    </form>
                                </div>
                            </td>
                            <td style="text-align:right">
                                <strong style="font-family:var(--font-head);color:var(--terracota)">
                                    S/. {{ number_format($item['subtotal'], 2) }}
                                </strong>
                            </td>
                            <td>
                                <form action="{{ route('carrito.quitar', $item['equipo']->id_equipo) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm"
                                            style="background:var(--terra-lt);color:var(--terra-dk);border:none;cursor:pointer;border-radius:6px"
                                            onclick="return confirm('¿Quitar este equipo del carrito?')">✕</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top:1rem">
                <form action="{{ route('carrito.vaciar') }}" method="POST" style="display:inline">
                    @csrf
                    <button class="btn btn-ghost btn-sm"
                            onclick="return confirm('¿Vaciar el carrito completo?')">
                        🗑 Vaciar carrito
                    </button>
                </form>
            </div>
        </div>

        <!-- Resumen lateral -->
        <div class="card" style="position:sticky;top:80px">
            <h3 style="font-family:var(--font-head);font-size:1.15rem;font-weight:700;
                       margin-bottom:1.2rem;color:var(--ink)">Resumen de membresías</h3>

            @foreach($equipos as $item)
            <div style="display:flex;justify-content:space-between;font-size:.85rem;
                        padding:.4rem 0;border-bottom:1px solid var(--sand-dk)">
                <span style="color:var(--ink-soft)">{{ $item['equipo']->nombre }}
                    <span style="background:var(--sand-dk);border-radius:99px;padding:.1rem .45rem;font-size:.75rem">×{{ $item['cantidad'] }}</span>
                </span>
                <span style="font-weight:600">S/. {{ number_format($item['subtotal'], 2) }}</span>
            </div>
            @endforeach

            <div style="display:flex;justify-content:space-between;
                        padding:.8rem 0;border-top:2px solid var(--ink);margin-top:.4rem">
                <span style="font-family:var(--font-head);font-weight:700;font-size:1.1rem">Total</span>
                <span style="font-family:var(--font-head);font-weight:900;font-size:1.4rem;color:var(--terracota)">
                    S/. {{ number_format($total, 2) }}
                </span>
            </div>

            <a href="{{ route('carrito.confirmar') }}" class="btn btn-primary"
               style="width:100%;justify-content:center;padding:.8rem;margin-top:.5rem;font-size:.95rem">
                Confirmar membresías →
            </a>
        </div>

    </div>
@endif

@push('styles')
<style>
@media(max-width:900px){
    .carrito-layout { grid-template-columns: 1fr !important; }
}
</style>
@endpush

@endsection
