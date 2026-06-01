{{-- resources/views/equipos/galeria.blade.php --}}
@extends('layouts.app')
@section('titulo', 'Galería de Equipos')

@section('contenido')

<!-- Encabezado -->
<div class="page-header">
    <div>
        <h1 class="page-title">
            Galería de Equipos
            <span class="page-title-count" id="conteo-label">({{ $equipos->count() }} equipos)</span>
        </h1>
        <p style="color:var(--ink-soft);font-size:.9rem;margin-top:.3rem">Explora todos los equipos del centro</p>
    </div>
    <a href="{{ route('equipos.index') }}" class="btn btn-ghost btn-sm">Vista tabla →</a>
</div>

<!-- Barra de filtros -->
<div style="background:var(--cream);border-radius:var(--radius);padding:1rem 1.4rem;
            box-shadow:var(--shadow-sm);border:1px solid rgba(28,26,23,.06);
            display:flex;gap:.8rem;flex-wrap:wrap;align-items:center;margin-bottom:1.5rem">

    <!-- Búsqueda -->
    <div style="flex:1;min-width:200px;position:relative">
        <span style="position:absolute;left:.85rem;top:50%;transform:translateY(-50%);
                     font-size:1rem;color:var(--ink-soft);pointer-events:none">🔍</span>
        <input
            type="text" id="busqueda"
            placeholder="Buscar por nombre…"
            oninput="filtrarEquipos()"
            style="width:100%;padding:.6rem .9rem .6rem 2.4rem;
                   border:1.5px solid rgba(28,26,23,.12);border-radius:99px;
                   font-family:var(--font-body);font-size:.9rem;
                   background:var(--sand);color:var(--ink);transition:var(--trans)"
            onfocus="this.style.borderColor='var(--terracota)';this.style.background='#fff'"
            onblur="this.style.borderColor='rgba(28,26,23,.12)';this.style.background='var(--sand)'"
        >
    </div>

    <!-- Filtro deporte -->
    <form method="GET" action="{{ route('equipos.galeria') }}"
          style="display:flex;gap:.5rem;align-items:center">
        <select
            name="deporte"
            onchange="this.form.submit()"
            style="padding:.6rem 1rem;border:1.5px solid rgba(28,26,23,.12);border-radius:99px;
                   font-family:var(--font-body);font-size:.88rem;
                   background:var(--sand);color:var(--ink);cursor:pointer;transition:var(--trans)"
            onfocus="this.style.borderColor='var(--terracota)'"
            onblur="this.style.borderColor='rgba(28,26,23,.12)'"
        >
            <option value="">Todos los deportes</option>
            @foreach($deportes as $dep)
                <option value="{{ $dep->id_deporte }}"
                    {{ $deporteActual == $dep->id_deporte ? 'selected' : '' }}>
                    {{ $dep->nombre }}
                </option>
            @endforeach
        </select>

        @if($deporteActual)
            <a href="{{ route('equipos.galeria') }}" class="btn btn-ghost btn-sm"
               style="border-radius:99px">✕</a>
        @endif
    </form>
</div>

<!-- Sin resultados (JS) -->
<div id="sin-resultados" style="display:none;text-align:center;padding:4rem;
     background:var(--cream);border-radius:var(--radius);border:1px dashed rgba(28,26,23,.15)">
    <p style="font-size:2.5rem;margin-bottom:.8rem">🔍</p>
    <p style="color:var(--ink-soft);font-size:1rem">No se encontraron equipos con ese nombre.</p>
</div>

@if($equipos->isEmpty())
    <div style="text-align:center;padding:4rem;background:var(--cream);
                border-radius:var(--radius);border:1px dashed rgba(28,26,23,.15)">
        <p style="font-size:2.5rem;margin-bottom:.8rem">🏆</p>
        <p style="color:var(--ink-soft)">No hay equipos en este deporte.</p>
    </div>
@else
    <div class="galeria-grid" id="galeria-grid">
        @foreach($equipos as $equipo)
        <div class="producto-card" data-nombre="{{ strtolower($equipo->nombre) }}">

            <!-- Escudo -->
            <div class="producto-card-img-wrap">
                @if($equipo->escudo && file_exists(public_path('img/equipos/' . $equipo->escudo)))
                    <img src="{{ asset('img/equipos/' . $equipo->escudo) }}"
                         alt="Escudo de {{ $equipo->nombre }}">
                @else
                    <div class="no-foto" style="display:flex;align-items:center;justify-content:center;
                                                font-size:3rem;height:100%;background:var(--sand-dk)">🛡</div>
                @endif
            </div>

            <div class="producto-card-body">
                <p class="marca">{{ $equipo->ciudad }} · {{ $equipo->fundacion }}</p>
                <h3>{{ $equipo->nombre }}</h3>
                <p class="precio">S/. {{ number_format($equipo->precio_membresia, 2) }}/mes</p>
            </div>

            <div class="producto-card-footer">
                <span class="badge badge-cat">{{ $equipo->deporte->nombre ?? 'Sin deporte' }}</span>
                <div style="display:flex;gap:.4rem">
                    <a href="{{ route('equipos.show', $equipo->id_equipo) }}"
                       class="btn btn-ghost btn-sm">Ver</a>

                    @auth
                        @if(auth()->user()->rol === 'user')
                            <form action="{{ route('carrito.agregar', $equipo->id_equipo) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">+ Carrito</button>
                            </form>
                        @endif
                    @endauth
                </div>
            </div>

        </div>
        @endforeach
    </div>
@endif

@endsection

@push('scripts')
<script>
function filtrarEquipos() {
    const term   = document.getElementById('busqueda').value.toLowerCase().trim();
    const cards  = document.querySelectorAll('#galeria-grid .producto-card');
    const sinRes = document.getElementById('sin-resultados');
    const conteo = document.getElementById('conteo-label');
    let vis = 0;

    cards.forEach(c => {
        const match = (c.dataset.nombre || '').includes(term);
        c.style.display = match ? '' : 'none';
        if (match) vis++;
    });

    conteo.textContent = '(' + vis + ' equipo' + (vis !== 1 ? 's' : '') + ')';
    sinRes.style.display = vis === 0 ? 'block' : 'none';
}
</script>
@endpush
