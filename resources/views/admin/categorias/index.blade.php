<x-layouts.admin>

    @if ($categoriaPadre)

        <h1>
            Subcategorías de {{ $categoriaPadre['nombre'] }}
        </h1>

        <a href="{{ route('admin.categorias.index') }}">
            Volver a categorías
        </a>

    @else

        <h1>Gestión de categorías</h1>

    @endif

    <a href="{{ route('admin.categorias.create') }}">
        + Nueva categoría
    </a>

    <table class="tabla-categorias">

        <thead>

            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>

        </thead>

        <tbody>

            @forelse ($categorias as $categoria)

                <tr>

                    <td>{{ $categoria['id'] }}</td>

                    <td>{{ $categoria['nombre'] }}</td>

                    <td>
                        {{ $categoria['activo']
                            ? 'Activo' : 'Inactivo' }}
                    </td>

                    <td>

                        <a href="{{ route(
                            'admin.categorias.edit',
                            $categoria['id']
                        ) }}">
                            Modificar
                        </a>

                        <button type="button" disabled>
                            {{ $categoria['activo']
                                ? 'Inactivar' : 'Activar' }}
                        </button>

                        @if ($categoria['padre_id'] === null)

                            <a href="{{ route(
                                'admin.categorias.index',
                                ['padre' => $categoria['id']]
                            ) }}">
                                Ver subcategorías
                            </a>

                        @endif

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="4">
                        No hay categorías para mostrar
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</x-layouts.admin>