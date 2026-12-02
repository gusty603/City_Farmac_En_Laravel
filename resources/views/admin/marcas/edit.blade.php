<x-layouts.admin>

    <h1>Modificar marca</h1>

    <form class="formulario-marca">

        <label for="nombre">Nombre</label>

        <input type="text"
               name="nombre"
               id="nombre"
               value="{{ $marca['nombre'] }}"
               required>

        <button type="button" disabled>
            Guardar cambios
        </button>

        <a href="{{ route('admin.marcas.index') }}">
            Cancelar
        </a>

    </form>

</x-layouts.admin>