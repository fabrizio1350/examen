<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión · ProductosApp</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink:       #1C1A17;
            --sand:      #F5F0E8;
            --sand-dk:   #EAE3D5;
            --cream:     #FDFAF4;
            --terra:     #C85A3A;
            --terra-dk:  #9E3E23;
            --terra-lt:  #F0C4B4;
            --esm:       #2A7A5F;
            --font-head: 'Playfair Display', Georgia, serif;
            --font-body: 'DM Sans', sans-serif;
            --trans:     all .22s cubic-bezier(.4,0,.2,1);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: var(--font-body);
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: var(--ink);
        }

        /* Panel izquierdo — decorativo */
        .panel-art {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 3rem;
            background: var(--ink);
        }

        /* Formas decorativas SVG-like con CSS */
        .panel-art::before {
            content: '';
            position: absolute;
            top: -80px; left: -80px;
            width: 420px; height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(200,90,58,.18) 0%, transparent 70%);
        }
        .panel-art::after {
            content: '';
            position: absolute;
            bottom: -60px; right: -60px;
            width: 320px; height: 320px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(42,122,95,.2) 0%, transparent 70%);
        }

        /* Cuadrícula decorativa */
        .grid-bg {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(245,240,232,.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(245,240,232,.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* Círculos flotantes */
        .float-circle {
            position: absolute;
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }
        .fc1 {
            width: 80px; height: 80px;
            top: 18%; right: 15%;
            border: 2px solid rgba(200,90,58,.25);
            animation-delay: 0s;
        }
        .fc2 {
            width: 40px; height: 40px;
            top: 35%; left: 20%;
            background: rgba(42,122,95,.15);
            animation-delay: -2s;
        }
        .fc3 {
            width: 120px; height: 120px;
            top: 50%; right: 10%;
            border: 1px solid rgba(245,240,232,.07);
            animation-delay: -4s;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-18px) rotate(5deg); }
        }

        /* Número decorativo grande */
        .art-number {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            font-family: var(--font-head);
            font-size: 14rem;
            font-weight: 900;
            color: rgba(245,240,232,.025);
            user-select: none;
            pointer-events: none;
            letter-spacing: -.05em;
        }

        /* Tag "CICLO III" */
        .art-tag {
            position: absolute;
            top: 2.5rem; left: 3rem;
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: rgba(245,240,232,.4);
            display: flex;
            align-items: center;
            gap: .6rem;
        }
        .art-tag::before {
            content: '';
            width: 24px; height: 1px;
            background: rgba(245,240,232,.3);
        }

        .art-copy {
            position: relative; z-index: 2;
        }
        .art-copy h1 {
            font-family: var(--font-head);
            font-size: 3.2rem;
            font-weight: 900;
            color: var(--sand);
            line-height: 1.05;
            letter-spacing: -.03em;
            margin-bottom: 1rem;
        }
        .art-copy h1 em {
            color: var(--terra);
            font-style: normal;
        }
        .art-copy p {
            color: rgba(245,240,232,.5);
            font-size: .95rem;
            font-weight: 300;
            max-width: 320px;
            line-height: 1.6;
        }

        /* Línea de separación diagonal */
        .divider-line {
            width: 60px; height: 3px;
            background: linear-gradient(90deg, var(--terra), var(--esm));
            border-radius: 99px;
            margin-bottom: 1.5rem;
        }

        /* ════ PANEL FORMULARIO ════ */
        .panel-form {
            background: var(--cream);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            position: relative;
        }

        .login-box {
            width: 100%;
            max-width: 380px;
        }

        .login-logo {
            font-family: var(--font-head);
            font-size: 1.5rem;
            font-weight: 900;
            color: var(--ink);
            margin-bottom: 2.5rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }
        .login-logo span { color: var(--terra); }
        .login-logo-dot {
            width: 7px; height: 7px;
            background: var(--terra);
            border-radius: 50%;
        }

        .login-title {
            font-family: var(--font-head);
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: .4rem;
            letter-spacing: -.02em;
        }
        .login-sub {
            color: #8A8278;
            font-size: .88rem;
            margin-bottom: 2rem;
        }

        /* Inputs */
        .field { margin-bottom: 1.3rem; }
        .field label {
            display: block;
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .09em;
            text-transform: uppercase;
            color: #8A8278;
            margin-bottom: .5rem;
        }
        .field input {
            width: 100%;
            padding: .75rem 1rem;
            background: var(--sand);
            border: 1.5px solid var(--sand-dk);
            border-radius: 8px;
            font-family: var(--font-body);
            font-size: .95rem;
            color: var(--ink);
            transition: var(--trans);
        }
        .field input:focus {
            outline: none;
            border-color: var(--terra);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(200,90,58,.1);
        }
        .field input.has-error {
            border-color: var(--terra);
            background: #FFF5F3;
        }
        .field-error {
            color: var(--terra-dk);
            font-size: .78rem;
            margin-top: .4rem;
            display: flex;
            align-items: center;
            gap: .3rem;
        }

        .alert {
            padding: .8rem 1rem;
            border-radius: 8px;
            font-size: .875rem;
            margin-bottom: 1.2rem;
            font-weight: 500;
        }
        .alert-danger  { background: var(--terra-lt); color: var(--terra-dk); }
        .alert-success { background: #C8E8DF; color: var(--esm); }
        .alert-info    { background: #FFF5C2; color: #7A5A10; }

        .btn-submit {
            width: 100%;
            padding: .85rem;
            background: var(--ink);
            color: var(--sand);
            border: none;
            border-radius: 8px;
            font-family: var(--font-head);
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: .02em;
            cursor: pointer;
            transition: var(--trans);
            margin-top: .5rem;
            position: relative;
            overflow: hidden;
        }
        .btn-submit::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(200,90,58,.15), transparent);
            opacity: 0;
            transition: opacity .25s;
        }
        .btn-submit:hover {
            background: var(--terra-dk);
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(158,62,35,.35);
        }
        .btn-submit:hover::after { opacity: 1; }

        /* Hint */
        .hint-box {
            margin-top: 1.8rem;
            padding: .9rem 1rem;
            background: var(--sand);
            border-radius: 8px;
            font-size: .8rem;
            color: #8A8278;
            border-left: 3px solid var(--terra);
            line-height: 1.6;
        }
        .hint-box strong { color: var(--ink); }

        /* Responsive */
        @media (max-width: 720px) {
            body { grid-template-columns: 1fr; }
            .panel-art { display: none; }
            .panel-form { padding: 2rem 1.5rem; align-items: flex-start; padding-top: 3rem; }
        }
    </style>
</head>
<body>

    <!-- Panel decorativo -->
    <div class="panel-art">
        <div class="grid-bg"></div>
        <div class="art-number">PA</div>
        <div class="float-circle fc1"></div>
        <div class="float-circle fc2"></div>
        <div class="float-circle fc3"></div>

        <div class="art-tag">Desarrollo de Aplicaciones en Internet</div>

        <div class="art-copy">
            <div class="divider-line"></div>
            <h1>Catálogo<br>de <em>Productos</em></h1>
            <p>Gestiona tu inventario, explora la galería y administra el carrito de compras.</p>
        </div>
    </div>

    <!-- Panel formulario -->
    <div class="panel-form">
        <div class="login-box">

            <div class="login-logo">
                Productos<span>App</span>
                <span class="login-logo-dot"></span>
            </div>

            <h2 class="login-title">Bienvenido de vuelta</h2>
            <p class="login-sub">Ingresa tus credenciales para continuar</p>

            @if(session('success'))
                <div class="alert alert-success">✔ {{ session('success') }}</div>
            @endif
            @if(session('info'))
                <div class="alert alert-info">◆ {{ session('info') }}</div>
            @endif
            @if($errors->has('email') && !$errors->has('password'))
                <div class="alert alert-danger">✖ {{ $errors->first('email') }}</div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="field">
                    <label for="email">Correo electrónico</label>
                    <input
                        type="email" id="email" name="email"
                        value="{{ old('email') }}"
                        class="{{ $errors->has('email') ? 'has-error' : '' }}"
                        placeholder="nombre@correo.com"
                        autocomplete="email"
                    >
                    @error('email')
                        <p class="field-error">↑ {{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Contraseña</label>
                    <input
                        type="password" id="password" name="password"
                        class="{{ $errors->has('password') ? 'has-error' : '' }}"
                        placeholder="••••••••"
                        autocomplete="current-password"
                    >
                    @error('password')
                        <p class="field-error">↑ {{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-submit">Iniciar Sesión →</button>
            </form>

            <div class="hint-box">
                <strong>Credenciales de prueba</strong><br>
                Admin: admin@productosapp.com / admin123<br>
                Demo: &nbsp;demo@productosapp.com / demo123
            </div>

        </div>
    </div>

</body>
</html>
