<x-layouts.admin>

    <h1>Nueva marca</h1>

    <form class="formulario-marca">

        <label for="nombre">Nombre</label>

        <input type="text"
               name="nombre"
               id="nombre"
               placeholder="Ingrese el nombre de la marca"
               required>

        <button type="button" disabled>
            Guardar marca
        </button>

        <a href="{{ route('admin.marcas.index') }}">
            Cancelar
        </a>

    </form>

</x-layouts.admin>