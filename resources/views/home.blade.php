@extends('layouts.app')
@section('titulo', 'Inicio')
@section('contenido')

<div style="text-align:center;padding:3rem 1rem 2rem">
    <h1 style="font-family:var(--font-head);font-size:3rem;font-weight:900;color:var(--ink);margin-bottom:.5rem">
        Centro<span style="color:var(--terracota)">Deportivo</span>
    </h1>
    <p style="color:var(--ink-soft);font-size:1.1rem;margin-bottom:2rem">
        Sistema de gestión de equipos deportivos
    </p>

    <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;margin-bottom:2.5rem">
        <div class="card" style="min-width:140px;text-align:center">
            <p style="font-size:2.5rem;font-weight:900;color:var(--terracota);font-family:var(--font-head)">{{ $totalDeportes }}</p>
            <p style="color:var(--ink-soft);font-size:.9rem">Deportes</p>
        </div>
        <div class="card" style="min-width:140px;text-align:center">
            <p style="font-size:2.5rem;font-weight:900;color:var(--terracota);font-family:var(--font-head)">{{ $totalEquipos }}</p>
            <p style="color:var(--ink-soft);font-size:.9rem">Equipos</p>
        </div>
    </div>

    @auth
        <div style="display:flex;gap:.8rem;justify-content:center;flex-wrap:wrap">
            @if(Auth::user()->rol === 'admin')
                <a href="{{ route('equipos.index') }}" class="btn btn-primary">🏆 Gestionar Equipos</a>
                <a href="{{ route('deportes.index') }}" class="btn btn-ghost">⚽ Gestionar Deportes</a>
                <a href="{{ route('equipos.galeria') }}" class="btn btn-ghost">🖼 Ver Galería</a>
            @else
                <a href="{{ route('equipos.galeria') }}" class="btn btn-primary">🖼 Ver Galería</a>
                <a href="{{ route('deportes.index') }}" class="btn btn-ghost">⚽ Ver Deportes</a>
                <a href="{{ route('carrito.index') }}" class="btn btn-ghost">🛒 Mi carrito</a>
            @endif
            <a href="{{ route('perfil.index') }}" class="btn btn-ghost">👤 Mi Perfil</a>
        </div>
    @else
        <a href="{{ route('login') }}" class="btn btn-primary">Iniciar sesión</a>
    @endauth
</div>
@endsection
