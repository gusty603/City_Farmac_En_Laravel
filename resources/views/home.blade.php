<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     @vite('resources/css/home.css') 
    <title>Document</title>
</head>
<body>
    <x-layouts.public title="Inicio - City Farmac">

    <h1>Bienvenido a City Farmac</h1>

    <section>
        <h2>Productos destacados</h2>

<!-- todo lo q este dentro de x-layouts.public se insertara en layout public en $slot -->
      <div class="grilla-productos">

            @foreach ($productosDestacados as $producto)

                <x-tarjeta-producto :producto=$producto/>

            @endforeach

        </div>    
    </section>
</x-layouts.public>
</body>
</html>