<x-layouts.admin>

    <h1>Modificar categoría</h1>

    <form class="formulario-categoria">

        <label for="nombre">Nombre</label>

        <input type="text"
               name="nombre"
               id="nombre"
               value="{{ $categoria['nombre'] }}"
               required>

        <label for="padre_id">Categoría padre</label>

        <select name="padre_id" id="padre_id">

            <option value=""
                @selected($categoria['padre_id'] === null)>

                Ninguna (categoría principal)

            </option>

            @foreach ($categoriasPadre as $padre)

                <option value="{{ $padre['id'] }}"
                    @selected($categoria['padre_id'] == $padre['id'])>

                    {{ $padre['nombre'] }}

                </option>

            @endforeach

        </select>

        <button type="button" disabled>
            Guardar cambios
        </button>

        <a href="{{ route('admin.categorias.index') }}">
            Cancelar
        </a>

    </form>

</x-layouts.admin>