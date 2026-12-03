<x-layouts.admin>

    <h1>Gestión de comentarios</h1>

    <!-- FILTROS -->

    <form action="{{ route('admin.comentarios.index') }}"
          method="GET"
          class="filtros-comentarios">

        <input type="hidden"
               name="producto"
               value="{{ request('producto') }}">

        <label for="estado">Estado</label>

        <select name="estado" id="estado">

            <option value="">
                Todos los comentarios
            </option>

            <option value="activo"
                @selected(request('estado') === 'activo')>

                Activos

            </option>

            <option value="inactivo"
                @selected(request('estado') === 'inactivo')>

                Inactivos

            </option>

        </select>

        <button type="submit">
            Filtrar
        </button>

        <a href="{{ route('admin.comentarios.index') }}">
            Limpiar filtros
        </a>

    </form>

    <p>{{ $comentarios->count() }} comentarios encontrados</p>

    <!-- TABLA DE COMENTARIOS -->

    <table class="tabla-comentarios">

        <thead>

            <tr>
                <th>ID</th>
                <th>Comentario</th>
                <th>Ranking</th>
                <th>Fecha</th>
                <th>Producto</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>

        </thead>

        <tbody>

            @forelse ($comentarios as $comentario)

                <tr>

                    <td>{{ $comentario['id'] }}</td>

                    <td>{{ $comentario['comentario'] }}</td>

                    <td class="ranking-comentario">

                        {{ str_repeat('★', $comentario['ranking']) }}

                        {{ str_repeat('☆', 5 - $comentario['ranking']) }}

                    </td>

                    <td>{{ $comentario['fecha'] }}</td>

                    <td>{{ $comentario['producto_nombre'] }}</td>

                    <td>

                        <span class="{{ $comentario['activo']
                            ? 'estado-aprobado'
                            : 'estado-desaprobado' }}">

                            {{ $comentario['activo']
                                ? 'Aprobado' : 'Desaprobado' }}

                        </span>

                    </td>

                    <td>

                        <button type="button"
                                class="btn-moderar"
                                disabled>

                            {{ $comentario['activo']
                                ? 'Desaprobar' : 'Aprobar' }}

                        </button>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7">
                        No hay comentarios para mostrar
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</x-layouts.admin>