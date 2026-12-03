<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>City Farmac - Administración</title>

    @vite('resources/css/admin.css')
</head>

<body>

    <header class="header-admin">

        <h2>City Farmac | Administración</h2>

        <a href="{{ route('home') }}">Ver sitio web</a>

    </header>

    <div class="contenedor-admin">

        <aside class="menu-admin">

            <h3>Administración</h3>

            <nav>

                <a href="{{ route('admin.dashboard') }}">
                    Dashboard
                </a>

                <a href="{{ route('admin.productos.index')}}">Productos</a>

                <a href="{{ route('admin.categorias.index') }}"> Categorías</a>

                <a href="{{ route('admin.marcas.index') }}">Marcas</a>

                <a href="{{ route('admin.comentarios.index') }}">Comentarios</a>

                <a href="{{ route('admin.usuarios.index') }}">Usuarios</a>

                <a href="{{ route('admin.perfiles.index') }}">Perfiles</a>

                <a href="{{ route('login') }}">
                    Volver al login
                </a>

            </nav>

        </aside>

        <main class="contenido-admin">

            {{ $slot }}

        </main>

    </div>

</body>

</html>