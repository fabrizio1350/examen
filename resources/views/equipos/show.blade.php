@extends('layouts.app')
@section('titulo', $equipo->nombre)
@section('contenido')

@if(Auth::user()->rol === 'admin')
    <a href="{{ route('equipos.index') }}" class="btn btn-ghost btn-sm" style="margin-bottom:1.8rem;display:inline-flex">← Volver a equipos</a>
@else
    <a href="{{ route('equipos.galeria') }}" class="btn btn-ghost btn-sm" style="margin-bottom:1.8rem;display:inline-flex">← Volver a la galería</a>
@endif

<div style="display:grid;grid-template-columns:1fr 1fr;gap:2.5rem" class="equipo-detail-grid">

    <div style="border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-lg);aspect-ratio:4/3;background:var(--sand-dk);display:flex;align-items:center;justify-content:center">
        @if($equipo->escudo && file_exists(public_path('img/equipos/'.$equipo->escudo)))
            <img src="{{ asset('img/equipos/'.$equipo->escudo) }}" alt="Escudo de {{ $equipo->nombre }}" style="width:100%;height:100%;object-fit:cover">
        @else
            <div style="display:flex;flex-direction:column;align-items:center;gap:.8rem;color:var(--ink-soft)">
                <span style="font-size:5rem">🛡</span>
                <span style="font-size:.9rem;text-transform:uppercase;letter-spacing:.05em">Sin escudo</span>
            </div>
        @endif
    </div>

    <div style="display:flex;flex-direction:column;justify-content:center;gap:1.2rem">
        <div><span class="badge badge-cat">{{ $equipo->deporte->nombre ?? 'Sin deporte' }}</span></div>

        <div>
            <p style="font-size:.8rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:var(--ink-soft);margin-bottom:.4rem">{{ $equipo->ciudad }}</p>
            <h1 style="font-family:var(--font-head);font-size:2.2rem;font-weight:900;color:var(--ink);line-height:1.1">{{ $equipo->nombre }}</h1>
        </div>

        <div style="display:flex;align-items:baseline;gap:.5rem">
            <span style="font-size:.85rem;color:var(--ink-soft)">Membresía</span>
            <span style="font-family:var(--font-head);font-size:2.6rem;font-weight:900;color:var(--terracota);line-height:1">
                S/. {{ number_format($equipo->precio_membresia, 2) }}
            </span>
        </div>

        <div style="height:1px;background:var(--sand-dk)"></div>

        <div style="display:flex;flex-direction:column;gap:.6rem">
            <div style="display:flex;justify-content:space-between;font-size:.9rem">
                <span style="color:var(--ink-soft);font-weight:500">Deporte</span>
                <span style="font-weight:600">{{ $equipo->deporte->nombre ?? '—' }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:.9rem">
                <span style="color:var(--ink-soft);font-weight:500">Ciudad</span>
                <span style="font-weight:600">{{ $equipo->ciudad }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:.9rem">
                <span style="color:var(--ink-soft);font-weight:500">Fundación</span>
                <span style="font-weight:600">{{ $equipo->fundacion }}</span>
            </div>
        </div>

        @if(Auth::user()->rol === 'user')
            <form action="{{ route('carrito.agregar', $equipo->id_equipo) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success" style="width:100%;justify-content:center;padding:.8rem">
                    🛒 Adquirir membresía
                </button>
            </form>
        @endif

        @if(Auth::user()->rol === 'admin')
            <div style="display:flex;gap:.8rem">
                <a href="{{ route('equipos.edit', $equipo->id_equipo) }}" class="btn btn-primary">Editar</a>
                <form action="{{ route('equipos.destroy', $equipo->id_equipo) }}" method="POST"
                      onsubmit="return confirm('¿Eliminar este equipo?')">
                    @csrf @method('DELETE')
                    <button class="btn" style="background:var(--terra-lt);color:var(--terra-dk);border:none;cursor:pointer">Eliminar</button>
                </form>
            </div>
        @endif
    </div>
</div>

@push('styles')
<style>@media(max-width:700px){ .equipo-detail-grid{ grid-template-columns:1fr !important; } }</style>
@endpush
@endsection
