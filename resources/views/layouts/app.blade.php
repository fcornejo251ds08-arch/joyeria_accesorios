<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Inicio') · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <style>
        /* Paleta personalizada: Marrón Elegante y Dorado Joyería */
        :root {
            --pico-primary: #b8860b;                   /* Dorado clásico */
            --pico-primary-background: #b8860b;        /* Fondo dorado para botones */
            --pico-primary-hover: #966c08;             /* Dorado oscuro al pasar el mouse */
            --pico-primary-hover-background: #966c08;  /* Fondo dorado oscuro al pasar el mouse */
            --pico-primary-focus: rgba(184, 134, 11, 0.25);
            --pico-background-color: #faf6f0;          /* Crema cálido muy suave */
            --pico-color: #3e2723;                     /* Marrón chocolate profundo para textos */
            --pico-h1-color: #2c1a16;
            --pico-h2-color: #3e2723;
            --pico-muted-color: #6d4c41;
            --pico-muted-border-color: #d7ccc8;
            --pico-card-background-color: #ffffff;
        }

        body > header {
            background-color: #2c1a16;         /* Barra superior marrón oscuro */
            border-bottom: 3px solid #d4af37;  /* Línea inferior dorada */
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
            margin-bottom: 2rem;
        }

        body > header nav strong {
            color: #f3d27a;                    /* Título principal en dorado brillante */
            letter-spacing: 0.5px;
        }

        body > header nav a {
            color: #efebe9;                    /* Enlaces en blanco hueso */
        }

        body > header nav a:hover {
            color: #f3d27a;                    /* Enlaces en dorado al pasar el cursor */
        }

        nav form   { margin: 0; }
        nav button { margin: 0; padding: .35rem .9rem; }

        body > footer {
            border-top: 1px solid #d7ccc8;
            padding-top: 1rem;
            margin-top: 3rem;
            color: #6d4c41;
        }

        .aviso-ok    { border-left: 6px solid #2f7d52; }
        .aviso-error { border-left: 6px solid #b3261e; }
        .acciones    { display: flex; gap: 1rem; align-items: center; }
        .estado-activo   { background: #e6f2ea; color: #2f7d52; }
        .estado-inactivo { background: #f6e3e3; color: #b3261e; }
        .est-pendiente   { background: #fff3cd; color: #6d4c00; }
        .est-confirmada  { background: #e8dfd5; color: #3e2723; }
        .est-atendida    { background: #e6f2ea; color: #2f7d52; }
        .est-cancelada   { background: #f6e3e3; color: #8c2520; }
    </style>
</head>
<body>
    <header>
        <nav class="container">
            <ul><li><strong>{{ config('app.name') }}</strong></li></ul>

            @auth
                <ul>
                    <li><a href="{{ route('inicio') }}">Inicio</a></li>
                    <li><a href="{{ route('categorias.index') }}">Categorías</a></li>
                    <li><a href="{{ route('productos.index') }}">Productos</a></li>
                    <li><a href="{{ route('ventas.index') }}">Ventas</a></li>
                    <li><a href="{{ route('reservas.index') }}">Reservas</a></li>
                    <li><a href="{{ route('clientes.index') }}">Clientes</a></li>
                    @if (auth()->user()->tieneRol('administrador'))
                        <li><a href="{{ route('usuarios.index') }}">Usuarios</a></li>
                    @endif
                </ul>
                <ul>
                    <li>
                        <small style="color: #efebe9;">
                            {{ auth()->user()->name }} · {{ auth()->user()->nombreRol() }}
                        </small>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="secondary outline">Salir</button>
                        </form>
                    </li>
                </ul>
            @endauth
        </nav>
    </header>

    <main class="container">
        @if (session('ok'))
            <article class="aviso-ok">{{ session('ok') }}</article>
        @endif
        @if (session('error'))
            <article class="aviso-error">{{ session('error') }}</article>
        @endif
        @if ($errors->any())
            <article class="aviso-error">
                <ul style="margin:0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </article>
        @endif

        @yield('contenido')
    </main>

    <footer class="container">
        <small>DSI406 · Tecnología Backend · IES Túpac Amaru</small>
    </footer>
</body>
</html>