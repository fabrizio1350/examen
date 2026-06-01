@extends('layouts.app')
@section('titulo', 'Deportes')
@section('contenido')

<div class="page-header">
    <h1 class="page-title">Deportes <span class="page-title-count">({{ $deportes->count() }})</span></h1>
    @if(Auth::user()->rol === 'admin')
        <a href="{{ route('deportes.create') }}" class="btn btn-primary btn-sm">+ Nuevo deporte</a>
    @endif
</div>

@if(session('success'))
    <div style="background:#d4edda;border:1px solid #c3e6cb;color:#155724;padding:.9rem 1.2rem;border-radius:8px;margin-bottom:1.2rem;">
        ✅ {{ session('success') }}
    </div>
@endif

@if($deportes->isEmpty())
    <p style="color:var(--ink-soft)">No hay deportes registrados aún.</p>
@else
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th><th>Nombre</th><th>Descripción</th><th>Equipos</th>
                    @if(Auth::user()->rol === 'admin')<th>Acciones</th>@endif
                </tr>
            </thead>
            <tbody>
                @foreach($deportes as $dep)
                <tr>
                    <td style="color:var(--ink-soft);font-size:.8rem">{{ $dep->id_deporte }}</td>
                    <td><strong>{{ $dep->nombre }}</strong></td>
                    <td style="color:var(--ink-soft)">{{ $dep->descripcion }}</td>
                    <td><span class="badge badge-ok">{{ $dep->equipos_count }}</span></td>
                    @if(Auth::user()->rol === 'admin')
                    <td style="display:flex;gap:.5rem">
                        <a href="{{ route('deportes.edit', $dep->id_deporte) }}" class="btn btn-ghost btn-sm">Editar</a>
                        <form action="{{ route('deportes.destroy', $dep->id_deporte) }}" method="POST"
                              onsubmit="return confirm('¿Eliminar el deporte {{ $dep->nombre }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm" style="background:var(--terra-lt);color:var(--terra-dk);border:none;cursor:pointer;border-radius:6px">Eliminar</button>
                        </form>
                    </td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
