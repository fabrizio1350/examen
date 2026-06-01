<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'CentroDeportivo') · DAI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        /* ════════════════════════════════════════════
           TOKENS DE DISEÑO
        ════════════════════════════════════════════ */
        :root {
            --ink:        #1C1A17;
            --ink-soft:   #5C5750;
            --sand:       #F5F0E8;
            --sand-dk:    #EAE3D5;
            --cream:      #FDFAF4;
            --terracota:  #C85A3A;
            --terra-dk:   #9E3E23;
            --terra-lt:   #F0C4B4;
            --esmeralda:  #2A7A5F;
            --esm-lt:     #C8E8DF;
            --gold:       #C89A2A;
            --gold-lt:    #F5E8C0;
            --radius-sm:  6px;
            --radius:     14px;
            --radius-lg:  22px;
            --shadow-sm:  0 2px 8px rgba(28,26,23,.07);
            --shadow:     0 6px 24px rgba(28,26,23,.11);
            --shadow-lg:  0 16px 48px rgba(28,26,23,.16);
            --font-head:  'Playfair Display', Georgia, serif;
            --font-body:  'DM Sans', sans-serif;
            --trans:      all .22s cubic-bezier(.4,0,.2,1);
        }

        /* ════════════════════════════════════════════
           BASE
        ════════════════════════════════════════════ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: var(--font-body);
            background: var(--sand);
            color: var(--ink);
            min-height: 100vh;
            line-height: 1.6;
        }

        /* Patrón de fondo sutil */
        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image:
                radial-gradient(circle at 20% 20%, rgba(200,90,58,.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(42,122,95,.05) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        a { color: var(--terracota); text-decoration: none; transition: var(--trans); }
        a:hover { color: var(--terra-dk); }

        /* ════════════════════════════════════════════
           NAVBAR
        ════════════════════════════════════════════ */
        .navbar {
            position: sticky; top: 0; z-index: 100;
            background: var(--ink);
            padding: 0 2.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
            box-shadow: 0 1px 0 rgba(255,255,255,.06), var(--shadow);
        }

        .brand {
            font-family: var(--font-head);
            font-size: 1.45rem;
            font-weight: 900;
            color: var(--sand);
            letter-spacing: -.02em;
            display: flex;
            align-items: center;
            gap: .45rem;
        }
        .brand-dot {
            width: 8px; height: 8px;
            background: var(--terracota);
            border-radius: 50%;
            display: inline-block;
            animation: pulse-dot 2.4s ease-in-out infinite;
        }
        @keyframes pulse-dot {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.4); opacity: .7; }
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: .2rem;
        }
        .nav-links a {
            color: rgba(245,240,232,.65);
            font-size: .875rem;
            font-weight: 500;
            padding: .45rem .9rem;
            border-radius: var(--radius-sm);
            transition: var(--trans);
            letter-spacing: .01em;
        }
        .nav-links a:hover {
            color: var(--sand);
            background: rgba(255,255,255,.08);
            text-decoration: none;
        }

        .btn-carrito {
            background: var(--terracota);
            color: #fff !important;
            padding: .45rem 1.1rem !important;
            border-radius: 99px !important;
            font-weight: 600 !important;
            font-size: .85rem !important;
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            transition: var(--trans) !important;
            box-shadow: 0 2px 8px rgba(200,90,58,.35);
        }
        .btn-carrito:hover {
            background: var(--terra-dk) !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(200,90,58,.45) !important;
            text-decoration: none !important;
        }

        .btn-logout {
            background: transparent;
            border: 1.5px solid rgba(245,240,232,.2);
            color: rgba(245,240,232,.65);
            padding: .38rem .9rem;
            border-radius: var(--radius-sm);
            font-family: var(--font-body);
            font-size: .85rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--trans);
            margin-left: .4rem;
        }
        .btn-logout:hover {
            border-color: rgba(245,240,232,.5);
            color: var(--sand);
            background: rgba(255,255,255,.06);
        }

        /* ════════════════════════════════════════════
           CONTENIDO
        ════════════════════════════════════════════ */
        .main-content {
            position: relative; z-index: 1;
            max-width: 1180px;
            margin: 0 auto;
            padding: 2.5rem 1.5rem 4rem;
        }

        /* ════════════════════════════════════════════
           CARDS
        ════════════════════════════════════════════ */
        .card {
            background: var(--cream);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            padding: 1.8rem;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(28,26,23,.06);
        }

        /* ════════════════════════════════════════════
           BOTONES
        ════════════════════════════════════════════ */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .55rem 1.25rem;
            border-radius: 99px;
            font-family: var(--font-body);
            font-weight: 600;
            font-size: .875rem;
            cursor: pointer;
            border: none;
            transition: var(--trans);
            letter-spacing: .01em;
            text-decoration: none !important;
        }
        .btn-primary {
            background: var(--terracota);
            color: #fff;
            box-shadow: 0 2px 10px rgba(200,90,58,.3);
        }
        .btn-primary:hover {
            background: var(--terra-dk);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(200,90,58,.4);
        }
        .btn-success {
            background: var(--esmeralda);
            color: #fff;
            box-shadow: 0 2px 10px rgba(42,122,95,.25);
        }
        .btn-success:hover {
            background: #1f5f47;
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(42,122,95,.35);
        }
        .btn-outline {
            background: transparent;
            border: 1.5px solid var(--ink);
            color: var(--ink);
        }
        .btn-outline:hover {
            background: var(--ink);
            color: var(--sand);
        }
        .btn-danger {
            background: #8B1A1A;
            color: #fff;
        }
        .btn-danger:hover {
            background: #6B1212;
            color: #fff;
        }
        .btn-ghost {
            background: var(--sand-dk);
            color: var(--ink-soft);
            border: 1px solid rgba(28,26,23,.1);
        }
        .btn-ghost:hover { background: var(--sand); color: var(--ink); }
        .btn-sm { padding: .35rem .85rem; font-size: .8rem; }
        .btn:disabled, .btn[disabled] {
            opacity: .45; cursor: not-allowed;
            transform: none !important;
            box-shadow: none !important;
        }

        /* ════════════════════════════════════════════
           TABLAS
        ════════════════════════════════════════════ */
        .table-wrap {
            border-radius: var(--radius);
            overflow: hidden;
            border: 1px solid rgba(28,26,23,.08);
        }
        table { width: 100%; border-collapse: collapse; }
        thead { background: var(--ink); }
        th {
            color: var(--sand);
            padding: .85rem 1.1rem;
            text-align: left;
            font-size: .8rem;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        td {
            padding: .8rem 1.1rem;
            font-size: .9rem;
            border-bottom: 1px solid var(--sand-dk);
            vertical-align: middle;
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr { background: var(--cream); transition: background .15s; }
        tbody tr:hover td { background: var(--sand); }

        /* ════════════════════════════════════════════
           BADGES
        ════════════════════════════════════════════ */
        .badge {
            display: inline-block;
            padding: .2rem .7rem;
            border-radius: 99px;
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .02em;
        }
        .badge-default  { background: var(--sand-dk); color: var(--ink-soft); }
        .badge-ok       { background: var(--esm-lt); color: var(--esmeralda); }
        .badge-warn     { background: var(--gold-lt); color: #8B6A10; }
        .badge-danger   { background: var(--terra-lt); color: var(--terra-dk); }
        .badge-cat      { background: var(--sand-dk); color: var(--ink); border: 1px solid rgba(28,26,23,.1); }

        /* ════════════════════════════════════════════
           GALERÍA DE PRODUCTOS
        ════════════════════════════════════════════ */
        .galeria-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(248px, 1fr));
            gap: 1.4rem;
            margin-top: 1.5rem;
        }

        .producto-card {
            background: var(--cream);
            border-radius: var(--radius);
            overflow: hidden;
            border: 1px solid rgba(28,26,23,.06);
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-direction: column;
            transition: transform .28s cubic-bezier(.34,1.56,.64,1), box-shadow .25s;
            cursor: pointer;
        }
        .producto-card:hover {
            transform: translateY(-6px) rotate(.3deg);
            box-shadow: var(--shadow-lg);
        }
        .producto-card-img-wrap {
            position: relative;
            overflow: hidden;
            height: 210px;
            background: var(--sand-dk);
        }
        .producto-card img {
            width: 100%; height: 100%;
            object-fit: cover;
            transition: transform .5s ease;
        }
        .producto-card:hover img { transform: scale(1.07); }
        .no-foto {
            width: 100%; height: 100%;
            display: flex; align-items: center; justify-content: center;
            color: var(--ink-soft); font-size: .85rem;
            letter-spacing: .05em;
            text-transform: uppercase;
        }
        .badge-agotado {
            position: absolute; top: 12px; left: 12px;
            background: var(--ink);
            color: var(--sand);
            font-size: .72rem; font-weight: 700;
            padding: .3rem .75rem;
            border-radius: 99px;
            letter-spacing: .06em;
            text-transform: uppercase;
        }
        .producto-card-body {
            padding: 1.1rem 1.2rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            gap: .3rem;
        }
        .producto-card-body h3 {
            font-family: var(--font-head);
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--ink);
            line-height: 1.3;
        }
        .producto-card-body .marca {
            font-size: .8rem;
            color: var(--ink-soft);
            text-transform: uppercase;
            letter-spacing: .06em;
        }
        .producto-card-body .precio {
            font-family: var(--font-head);
            font-size: 1.3rem;
            font-weight: 900;
            color: var(--terracota);
            margin-top: auto;
            padding-top: .5rem;
        }
        .producto-card-footer {
            padding: .85rem 1.2rem;
            border-top: 1px solid var(--sand-dk);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .5rem;
        }

        /* ════════════════════════════════════════════
           ALERTAS FLASH
        ════════════════════════════════════════════ */
        .flash-bar {
            padding: .85rem 1.2rem;
            border-radius: var(--radius-sm);
            margin-bottom: 1.2rem;
            font-size: .9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: .6rem;
            animation: slideDown .3s ease;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .flash-success {
            background: var(--esm-lt);
            color: var(--esmeralda);
            border-left: 3px solid var(--esmeralda);
        }
        .flash-danger {
            background: var(--terra-lt);
            color: var(--terra-dk);
            border-left: 3px solid var(--terracota);
        }
        .flash-info {
            background: var(--gold-lt);
            color: #7A5A10;
            border-left: 3px solid var(--gold);
        }

        /* ════════════════════════════════════════════
           FORMULARIOS
        ════════════════════════════════════════════ */
        .form-group { margin-bottom: 1.2rem; }
        .form-group label {
            display: block;
            font-weight: 600;
            font-size: .82rem;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--ink-soft);
            margin-bottom: .45rem;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: .65rem 1rem;
            border: 1.5px solid rgba(28,26,23,.15);
            border-radius: var(--radius-sm);
            font-family: var(--font-body);
            font-size: .95rem;
            background: var(--cream);
            color: var(--ink);
            transition: var(--trans);
        }
        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: var(--terracota);
            box-shadow: 0 0 0 3px rgba(200,90,58,.12);
        }
        .form-error { color: var(--terracota); font-size: .8rem; margin-top: .35rem; }

        /* ════════════════════════════════════════════
           PÁGINA HEADING
        ════════════════════════════════════════════ */
        .page-header {
            margin-bottom: 2rem;
            padding-bottom: 1.2rem;
            border-bottom: 2px solid var(--sand-dk);
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .page-title {
            font-family: var(--font-head);
            font-size: 2rem;
            font-weight: 900;
            color: var(--ink);
            letter-spacing: -.03em;
            line-height: 1.1;
        }
        .page-title-count {
            font-family: var(--font-body);
            font-size: .95rem;
            font-weight: 400;
            color: var(--ink-soft);
            margin-left: .5rem;
        }

        /* ════════════════════════════════════════════
           FOOTER
        ════════════════════════════════════════════ */
        .site-footer {
            position: relative; z-index: 1;
            text-align: center;
            padding: 1.8rem;
            color: var(--ink-soft);
            font-size: .8rem;
            border-top: 1px solid var(--sand-dk);
            letter-spacing: .03em;
        }
        .site-footer span { color: var(--terracota); }

        /* ════════════════════════════════════════════
           SCROLLBAR
        ════════════════════════════════════════════ */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--sand); }
        ::-webkit-scrollbar-thumb { background: var(--ink-soft); border-radius: 99px; }
    </style>
    @stack('styles')
</head>
<body>

<!-- ════ NAVBAR ════ -->
<nav class="navbar">
    <a href="{{ route('home') }}" class="brand" style="text-decoration:none">
        Centro<span style="color:var(--terracota)">Deportivo</span>
        <span class="brand-dot"></span>
    </a>

    <div class="nav-links">
        @auth
            @if(Auth::user()->rol === 'admin')
                {{-- Menú Administrador --}}
                <a href="{{ route('deportes.index') }}">⚽ Deportes</a>
                <a href="{{ route('equipos.index') }}">🏆 Equipos</a>
                <a href="{{ route('equipos.galeria') }}">🖼 Galería</a>
            @else
                {{-- Menú Usuario Normal --}}
                <a href="{{ route('deportes.index') }}">⚽ Deportes</a>
                <a href="{{ route('equipos.galeria') }}">🖼 Galería</a>
                <a href="{{ route('carrito.index') }}" class="btn-carrito" style="margin-left:.5rem">
                    🛒 Carrito
                    @if(Auth::user()->carrito()->count() > 0)
                        <span style="background:rgba(255,255,255,.25);border-radius:99px;padding:.05rem .5rem;font-size:.78rem;">
                            {{ Auth::user()->carrito()->count() }}
                        </span>
                    @endif
                </a>
            @endif

            <a href="{{ route('perfil.index') }}" style="font-size:.85rem;color:var(--ink-soft)">
                👤 {{ Auth::user()->name }}
            </a>

            <form action="{{ route('logout') }}" method="POST" style="display:inline">
                @csrf
                <button type="submit" class="btn-logout">Salir</button>
            </form>
        @else
            <a href="{{ route('login') }}">Iniciar sesión</a>
        @endauth
    </div>
</nav>

<!-- ════ CONTENIDO ════ -->
<main class="main-content">
    @if(session('success'))
        <div class="flash-bar flash-success">✔ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="flash-bar flash-danger">✖ {{ session('error') }}</div>
    @endif
    @if(session('info'))
        <div class="flash-bar flash-info">◆ {{ session('info') }}</div>
    @endif

    @yield('contenido')
</main>

<!-- ════ FOOTER ════ -->
<footer class="site-footer">
    Desarrollo de Aplicaciones en Internet &nbsp;·&nbsp; Ciclo III &nbsp;·&nbsp; <span>{{ date('Y') }}</span>
</footer>

@stack('scripts')
</body>
</html>
