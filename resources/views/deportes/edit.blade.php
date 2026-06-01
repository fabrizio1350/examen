@extends('layouts.app')
@section('titulo', 'Editar Deporte')
@section('contenido')

<a href="{{ route('deportes.index') }}" class="btn btn-ghost btn-sm" style="margin-bottom:1.5rem;display:inline-flex">← Volver</a>

<div class="card" style="max-width:560px">
    <h2 style="font-family:var(--font-head);font-size:1.4rem;margin-bottom:1.5rem">Editar: {{ $deporte->nombre }}</h2>

    <form action="{{ route('deportes.update', $deporte->id_deporte) }}" method="POST">
        @csrf @method('PUT')

        <div style="margin-bottom:1rem">
            <label style="display:block;font-weight:600;margin-bottom:.4rem">Nombre <span style="color:var(--terracota)">*</span></label>
            <input type="text" name="nombre" value="{{ old('nombre', $deporte->nombre) }}"
                   style="width:100%;padding:.6rem .9rem;border:1.5px solid {{ $errors->has('nombre') ? 'var(--terracota)' : 'rgba(28,26,23,.15)' }};border-radius:8px;font-family:var(--font-body);font-size:.95rem">
            @error('nombre') <p style="color:var(--terracota);font-size:.83rem;margin-top:.3rem">{{ $message }}</p> @enderror
        </div>

        <div style="margin-bottom:1.5rem">
            <label style="display:block;font-weight:600;margin-bottom:.4rem">Descripción <span style="color:var(--terracota)">*</span></label>
            <textarea name="descripcion" rows="3"
                      style="width:100%;padding:.6rem .9rem;border:1.5px solid {{ $errors->has('descripcion') ? 'var(--terracota)' : 'rgba(28,26,23,.15)' }};border-radius:8px;font-family:var(--font-body);font-size:.95rem;resize:vertical">{{ old('descripcion', $deporte->descripcion) }}</textarea>
            @error('descripcion') <p style="color:var(--terracota);font-size:.83rem;margin-top:.3rem">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Actualizar deporte</button>
    </form>
</div>
@endsection
