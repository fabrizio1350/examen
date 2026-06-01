@extends('layouts.app')
@section('titulo', 'Mi Perfil')
@section('contenido')

<div class="page-header">
    <h1 class="page-title">Mi Perfil</h1>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;max-width:900px" class="perfil-grid">

    {{-- Actualizar nombre --}}
    <div class="card">
        <h3 style="font-family:var(--font-head);font-size:1.15rem;margin-bottom:1.2rem">Datos personales</h3>

        @if(session('success_nombre'))
            <div style="background:#d4edda;border:1px solid #c3e6cb;color:#155724;padding:.8rem 1rem;border-radius:8px;margin-bottom:1rem;">
                ✅ {{ session('success_nombre') }}
            </div>
        @endif

        <form action="{{ route('perfil.nombre') }}" method="POST">
            @csrf
            <div style="margin-bottom:.8rem">
                <label style="display:block;font-weight:600;margin-bottom:.4rem">Correo electrónico</label>
                <input type="text" value="{{ Auth::user()->email }}" disabled
                       style="width:100%;padding:.6rem .9rem;border:1.5px solid rgba(28,26,23,.1);border-radius:8px;font-family:var(--font-body);font-size:.95rem;background:var(--sand-dk);color:var(--ink-soft)">
            </div>
            <div style="margin-bottom:1rem">
                <label style="display:block;font-weight:600;margin-bottom:.4rem">Nombre <span style="color:var(--terracota)">*</span></label>
                <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                       style="width:100%;padding:.6rem .9rem;border:1.5px solid {{ $errors->has('name') ? 'var(--terracota)' : 'rgba(28,26,23,.15)' }};border-radius:8px;font-family:var(--font-body);font-size:.95rem">
                @error('name') <p style="color:var(--terracota);font-size:.83rem;margin-top:.3rem">{{ $message }}</p> @enderror
            </div>
            <div style="margin-bottom:.6rem">
                <label style="display:block;font-weight:600;margin-bottom:.4rem">Rol</label>
                <span class="badge {{ Auth::user()->rol === 'admin' ? 'badge-ok' : 'badge-cat' }}">
                    {{ Auth::user()->rol === 'admin' ? 'Administrador' : 'Usuario' }}
                </span>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-top:.8rem">Actualizar nombre</button>
        </form>
    </div>

    {{-- Cambiar contraseña --}}
    <div class="card">
        <h3 style="font-family:var(--font-head);font-size:1.15rem;margin-bottom:1.2rem">Cambiar contraseña</h3>

        @if(session('success_password'))
            <div style="background:#d4edda;border:1px solid #c3e6cb;color:#155724;padding:.8rem 1rem;border-radius:8px;margin-bottom:1rem;">
                ✅ {{ session('success_password') }}
            </div>
        @endif

        <form action="{{ route('perfil.password') }}" method="POST">
            @csrf
            <div style="margin-bottom:.8rem">
                <label style="display:block;font-weight:600;margin-bottom:.4rem">Contraseña actual <span style="color:var(--terracota)">*</span></label>
                <input type="password" name="password_actual"
                       style="width:100%;padding:.6rem .9rem;border:1.5px solid {{ $errors->has('password_actual') ? 'var(--terracota)' : 'rgba(28,26,23,.15)' }};border-radius:8px;font-family:var(--font-body);font-size:.95rem">
                @error('password_actual') <p style="color:var(--terracota);font-size:.83rem;margin-top:.3rem">{{ $message }}</p> @enderror
            </div>
            <div style="margin-bottom:.8rem">
                <label style="display:block;font-weight:600;margin-bottom:.4rem">Nueva contraseña <span style="color:var(--terracota)">*</span></label>
                <input type="password" name="password_nuevo"
                       style="width:100%;padding:.6rem .9rem;border:1.5px solid {{ $errors->has('password_nuevo') ? 'var(--terracota)' : 'rgba(28,26,23,.15)' }};border-radius:8px;font-family:var(--font-body);font-size:.95rem">
                @error('password_nuevo') <p style="color:var(--terracota);font-size:.83rem;margin-top:.3rem">{{ $message }}</p> @enderror
            </div>
            <div style="margin-bottom:1rem">
                <label style="display:block;font-weight:600;margin-bottom:.4rem">Confirmar nueva contraseña <span style="color:var(--terracota)">*</span></label>
                <input type="password" name="password_nuevo_confirmation"
                       style="width:100%;padding:.6rem .9rem;border:1.5px solid rgba(28,26,23,.15);border-radius:8px;font-family:var(--font-body);font-size:.95rem">
            </div>
            <button type="submit" class="btn btn-primary">Cambiar contraseña</button>
        </form>
    </div>

</div>

@push('styles')
<style>
@media(max-width:700px){ .perfil-grid{ grid-template-columns:1fr !important; } }
</style>
@endpush
@endsection
