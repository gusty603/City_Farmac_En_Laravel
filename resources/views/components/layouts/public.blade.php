<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
       @vite('resources/css/public.css') 
    <title>Document</title>
</head>
<body>
    <header>
           <div >
            <p>Tu farmacia de confianza</p>
        </div>
        <nav class="navegacion">

            <a class="logo" href="{{ route('home') }}">
                City Farmac
            </a>

            <ul>
                <li>
                    <a href="{{ route('home') }}">Inicio</a>
                </li>

                <li>
                    <a href="{{ route('productos.index') }}">
                        Productos
                    </a>
                </li>

                <li>
                    <a href="{{ route('contacto') }}">
                        Contáctenos
                    </a>
                </li>
                <li><a href="{{ route('login') }}">
    Iniciar sesión
</a></li>
                <li><a href="{{ route('register') }}">
    Registrarse
</a></li>
            </ul>

        </nav>
    </header>
      <main>
        {{ $slot }}
    </main>
</body>
</html>