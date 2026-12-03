<x-layouts.admin>

    <h1>Gestión de perfiles</h1>

    <a href="{{ route('admin.perfiles.create') }}">
        + Nuevo perfil
    </a>

    <p>{{ $perfiles->count() }} perfiles encontrados</p>

    <table class="tabla-perfiles">

        <thead>

            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Cantidad de permisos</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>

        </thead>

        <tbody>

            @forelse ($perfiles as $perfil)

                <tr>

                    <td>{{ $perfil['id'] }}</td>

                    <td>{{ $perfil['nombre'] }}</td>

                    <td>{{ count($perfil['permisos']) }}</td>

                    <td>

                        <span class="{{ $perfil['activo']
                            ? 'estado-activo'
                            : 'estado-inactivo' }}">

                            {{ $perfil['activo']
                                ? 'Activo' : 'Inactivo' }}

                        </span>

                    </td>

                    <td>

                        <a href="{{ route('admin.perfiles.edit', $perfil['id']) }}">
                            Modificar
                        </a>

                        <button type="button" disabled>

                            {{ $perfil['activo']
                                ? 'Inactivar' : 'Activar' }}

                        </button>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="5">
                        No hay perfiles para mostrar
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</x-layouts.admin>