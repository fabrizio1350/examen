@extends('layouts.app')
@section('titulo', 'Acceso denegado')
@section('contenido')
<div style="text-align:center;padding:5rem 2rem">
    <p style="font-size:4rem;margin-bottom:1rem">🚫</p>
    <h1 style="font-family:var(--font-head);font-size:2rem;color:var(--ink);margin-bottom:.8rem">Acceso denegado</h1>
    <p style="color:var(--ink-soft);margin-bottom:1.8rem">No tienes permiso para acceder a esta página.</p>
    <a href="{{ route('home') }}" class="btn btn-primary">Volver al inicio</a>
</div>
@endsection
