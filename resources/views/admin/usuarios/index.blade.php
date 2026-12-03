<x-layouts.admin>

    <h1>Gestión de usuarios</h1>

    <a href="{{ route('admin.usuarios.create') }}">
        + Nuevo usuario
    </a>

    <p>{{ $usuarios->count() }} usuarios encontrados</p>

    <table class="tabla-usuarios">

        <thead>

            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Perfil</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>

        </thead>

        <tbody>

            @forelse ($usuarios as $usuario)

                <tr>

                    <td>{{ $usuario['id'] }}</td>

                    <td>{{ $usuario['perfil_nombre'] }}</td>

                    <td>{{ $usuario['email'] }}</td>

                    <td>{{ $usuario['perfil'] }}</td>

                    <td>

                        <span class="{{ $usuario['activo']
                            ? 'estado-activo'
                            : 'estado-inactivo' }}">

                            {{ $usuario['activo']
                                ? 'Activo' : 'Inactivo' }}

                        </span>

                    </td>

                    <td>

                        <a href="{{ route('admin.usuarios.edit', $usuario['id']) }}">
                            Modificar
                        </a>

                        <button type="button" disabled>

                            {{ $usuario['activo']
                                ? 'Inactivar' : 'Activar' }}

                        </button>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="6">
                        No hay usuarios para mostrar
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</x-layouts.admin>