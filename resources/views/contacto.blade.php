<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
         @vite('resources/css/contacto.css') 

    <title>Document</title>
</head>
<body>
    <x-layouts.public>

    <section class="contacto">
<h1>Contáctenos</h1>

        <p>Complete el formulario para realizar su consulta.</p>

        @if (session('success'))

           <x-aviso tipo="exito">
        {{ session('success') }}
           </x-aviso>
           
        @endif

        <form action="{{ route('contacto.enviar') }}" method="POST">

            @csrf

            <label for="nombre">Nombre y apellido</label>

            <input type="text" id="nombre" name="nombre"
                   value="{{ old('nombre') }}" required>

            @error('nombre')
                <span>{{ $message }}</span>
            @enderror


            <label for="email">Correo electrónico</label>

            <input type="email" id="email" name="email"
                   value="{{ old('email') }}" required>

            @error('email')
                <span>{{ $message }}</span>
            @enderror


            <label for="telefono">Teléfono</label>

            <input type="tel" id="telefono" name="telefono"
                   value="{{ old('telefono') }}" required>

            @error('telefono')
                <span>{{ $message }}</span>
            @enderror


            <label for="area">Área de la empresa</label>

            <select name="area" id="area" required>

                <option value="">Seleccione un área</option>

                <option value="ventas"
                    @selected(old('area') == 'ventas')>
                    Ventas
                </option>

                <option value="administracion"
                    @selected(old('area') == 'administracion')>
                    Administración
                </option>

                <option value="atencion"
                    @selected(old('area') == 'atencion')>
                    Atención al cliente
                </option>

            </select>

            @error('area')
                <span>{{ $message }}</span>
            @enderror


            <label for="comentario">Comentario</label>

            <textarea name="comentario" id="comentario"
                      rows="5" required>{{ old('comentario') }}</textarea>

            @error('comentario')
                <span>{{ $message }}</span>
            @enderror

            <button type="submit">Enviar consulta</button>

        </form>
    </section>
    </x-layouts.public>
</body>
</html>