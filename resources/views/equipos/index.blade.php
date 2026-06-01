@extends('layouts.app')
@section('titulo', 'Equipos')
@section('contenido')

<div class="page-header">
    <h1 class="page-title">Equipos <span class="page-title-count">({{ $equipos->count() }})</span></h1>
    @if(Auth::user()->rol === 'admin')
        <a href="{{ route('equipos.create') }}" class="btn btn-primary btn-sm">+ Nuevo equipo</a>
    @endif
</div>

@if(session('success'))
    <div style="background:#d4edda;border:1px solid #c3e6cb;color:#155724;padding:.9rem 1.2rem;border-radius:8px;margin-bottom:1.2rem;">
        ✅ {{ session('success') }}
    </div>
@endif

@if($equipos->isEmpty())
    <p style="color:var(--ink-soft)">No hay equipos registrados aún.</p>
@else
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Escudo</th><th>Nombre</th><th>Ciudad</th><th>Fundación</th>
                    <th>Membresía</th><th>Deporte</th><th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($equipos as $eq)
                <tr>
                    <td>
                        @if($eq->escudo && file_exists(public_path('img/equipos/'.$eq->escudo)))
                            <img src="{{ asset('img/equipos/'.$eq->escudo) }}" style="width:44px;height:44px;object-fit:cover;border-radius:6px">
                        @else
                            <div style="width:44px;height:44px;background:var(--sand-dk);border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:1.3rem">🛡</div>
                        @endif
                    </td>
                    <td><strong>{{ $eq->nombre }}</strong></td>
                    <td style="color:var(--ink-soft)">{{ $eq->ciudad }}</td>
                    <td style="color:var(--ink-soft)">{{ $eq->fundacion }}</td>
                    <td><span style="color:var(--terracota);font-weight:700">S/. {{ number_format($eq->precio_membresia,2) }}</span></td>
                    <td><span class="badge badge-cat">{{ $eq->deporte->nombre ?? '—' }}</span></td>
                    <td style="display:flex;gap:.4rem;flex-wrap:wrap">
                        <a href="{{ route('equipos.show', $eq->id_equipo) }}" class="btn btn-ghost btn-sm">Ver</a>
                        @if(Auth::user()->rol === 'admin')
                            <a href="{{ route('equipos.edit', $eq->id_equipo) }}" class="btn btn-ghost btn-sm">Editar</a>
                            <form action="{{ route('equipos.destroy', $eq->id_equipo) }}" method="POST"
                                  onsubmit="return confirm('¿Eliminar el equipo {{ $eq->nombre }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm" style="background:var(--terra-lt);color:var(--terra-dk);border:none;cursor:pointer;border-radius:6px">Eliminar</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
