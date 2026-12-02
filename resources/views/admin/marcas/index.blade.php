<x-layouts.admin>

    <h1>Gestión de marcas</h1>

    <a href="{{ route('admin.marcas.create') }}">
        + Nueva marca
    </a>

    <p>{{ $marcas->count() }} marcas encontradas</p>

    <table class="tabla-marcas">

        <thead>

            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>

        </thead>

        <tbody>

            @forelse ($marcas as $marca)

                <tr>

                    <td>{{ $marca['id'] }}</td>

                    <td>{{ $marca['nombre'] }}</td>

                    <td>
                        {{ $marca['activo'] ? 'Activo' : 'Inactivo' }}
                    </td>

                    <td>

                        <a href="{{ route('admin.marcas.edit', $marca['id']) }}">
                            Modificar
                        </a>

                        <button type="button" disabled>
                            {{ $marca['activo'] ? 'Inactivar' : 'Activar' }}
                        </button>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="4">
                        No hay marcas para mostrar
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</x-layouts.admin>