@extends('layouts.app')
@section('titulo', 'Editar Equipo')
@section('contenido')

<a href="{{ route('equipos.index') }}" class="btn btn-ghost btn-sm" style="margin-bottom:1.5rem;display:inline-flex">← Volver</a>

<div class="card" style="max-width:620px">
    <h2 style="font-family:var(--font-head);font-size:1.4rem;margin-bottom:1.5rem">Editar: {{ $equipo->nombre }}</h2>

    <form action="{{ route('equipos.update', $equipo->id_equipo) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem">
            <div>
                <label style="display:block;font-weight:600;margin-bottom:.4rem">Nombre <span style="color:var(--terracota)">*</span></label>
                <input type="text" name="nombre" value="{{ old('nombre', $equipo->nombre) }}"
                       style="width:100%;padding:.6rem .9rem;border:1.5px solid {{ $errors->has('nombre') ? 'var(--terracota)' : 'rgba(28,26,23,.15)' }};border-radius:8px;font-family:var(--font-body);font-size:.95rem">
                @error('nombre') <p style="color:var(--terracota);font-size:.83rem;margin-top:.3rem">{{ $message }}</p> @enderror
            </div>
            <div>
                <label style="display:block;font-weight:600;margin-bottom:.4rem">Ciudad <span style="color:var(--terracota)">*</span></label>
                <input type="text" name="ciudad" value="{{ old('ciudad', $equipo->ciudad) }}"
                       style="width:100%;padding:.6rem .9rem;border:1.5px solid {{ $errors->has('ciudad') ? 'var(--terracota)' : 'rgba(28,26,23,.15)' }};border-radius:8px;font-family:var(--font-body);font-size:.95rem">
                @error('ciudad') <p style="color:var(--terracota);font-size:.83rem;margin-top:.3rem">{{ $message }}</p> @enderror
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem">
            <div>
                <label style="display:block;font-weight:600;margin-bottom:.4rem">Año de fundación <span style="color:var(--terracota)">*</span></label>
                <input type="number" name="fundacion" value="{{ old('fundacion', $equipo->fundacion) }}" min="1800" max="{{ date('Y') }}"
                       style="width:100%;padding:.6rem .9rem;border:1.5px solid {{ $errors->has('fundacion') ? 'var(--terracota)' : 'rgba(28,26,23,.15)' }};border-radius:8px;font-family:var(--font-body);font-size:.95rem">
                @error('fundacion') <p style="color:var(--terracota);font-size:.83rem;margin-top:.3rem">{{ $message }}</p> @enderror
            </div>
            <div>
                <label style="display:block;font-weight:600;margin-bottom:.4rem">Precio membresía (S/.) <span style="color:var(--terracota)">*</span></label>
                <input type="number" name="precio_membresia" value="{{ old('precio_membresia', $equipo->precio_membresia) }}" step="0.01" min="0"
                       style="width:100%;padding:.6rem .9rem;border:1.5px solid {{ $errors->has('precio_membresia') ? 'var(--terracota)' : 'rgba(28,26,23,.15)' }};border-radius:8px;font-family:var(--font-body);font-size:.95rem">
                @error('precio_membresia') <p style="color:var(--terracota);font-size:.83rem;margin-top:.3rem">{{ $message }}</p> @enderror
            </div>
        </div>

        <div style="margin-bottom:1rem">
            <label style="display:block;font-weight:600;margin-bottom:.4rem">Deporte <span style="color:var(--terracota)">*</span></label>
            <select name="id_deporte" style="width:100%;padding:.6rem .9rem;border:1.5px solid rgba(28,26,23,.15);border-radius:8px;font-family:var(--font-body);font-size:.95rem;background:white">
                @foreach($deportes as $dep)
                    <option value="{{ $dep->id_deporte }}" {{ old('id_deporte', $equipo->id_deporte) == $dep->id_deporte ? 'selected' : '' }}>
                        {{ $dep->nombre }}
                    </option>
                @endforeach
            </select>
            @error('id_deporte') <p style="color:var(--terracota);font-size:.83rem;margin-top:.3rem">{{ $message }}</p> @enderror
        </div>

        <div style="margin-bottom:1.5rem">
            <label style="display:block;font-weight:600;margin-bottom:.4rem">Escudo actual</label>
            @if($equipo->escudo && file_exists(public_path('img/equipos/'.$equipo->escudo)))
                <img src="{{ asset('img/equipos/'.$equipo->escudo) }}" style="width:80px;height:80px;object-fit:cover;border-radius:8px;display:block;margin-bottom:.6rem">
            @else
                <p style="color:var(--ink-soft);font-size:.85rem;margin-bottom:.6rem">Sin escudo actual.</p>
            @endif
            <label style="display:block;font-weight:600;margin-bottom:.4rem">Subir nuevo escudo (reemplaza el anterior)</label>
            <input type="file" name="escudo" accept="image/jpg,image/jpeg,image/png,image/gif"
                   style="width:100%;padding:.5rem;border:1.5px dashed rgba(28,26,23,.2);border-radius:8px;font-family:var(--font-body);font-size:.9rem">
            <p style="color:var(--ink-soft);font-size:.8rem;margin-top:.3rem">Opcional. Formatos: jpg, jpeg, png, gif. Máx. 2MB.</p>
            @error('escudo') <p style="color:var(--terracota);font-size:.83rem;margin-top:.3rem">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Actualizar equipo</button>
    </form>
</div>
@endsection
