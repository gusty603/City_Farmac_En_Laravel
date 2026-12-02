<x-layouts.admin>

    <h1>Nueva categoría</h1>

    <form>

        <label for="nombre">Nombre</label>

        <input type="text"
               name="nombre"
               id="nombre"
               required>


        <label for="padre_id">Categoría padre</label>

        <select name="padre_id" id="padre_id">

            <option value="">
                Ninguna (categoría principal)
            </option>

            @foreach ($categoriasPadre as $padre)

                <option value="{{ $padre['id'] }}">

                    {{ $padre['nombre'] }}

                </option>

            @endforeach

        </select>

        <button type="button" disabled>
            Guardar categoría
        </button>

        <a href="{{ route('admin.categorias.index') }}">
            Cancelar
        </a>

    </form>

</x-layouts.admin>