<x-layouts.admin>

    <h1>Modificar usuario</h1>

    <form class="formulario-usuario">

        <label for="nombre">Nombre</label>

        <input type="text"
               name="nombre"
               id="nombre"
               value="{{ $usuario['nombre'] }}"
               required>


        <label for="email">Email</label>

        <input type="email"
               name="email"
               id="email"
               value="{{ $usuario['email'] }}"
               required>


        <label for="password">Nueva contraseña</label>

        <input type="password"
               name="password"
               id="password"
               autocomplete="new-password"
               placeholder="Dejar vacío para conservar la contraseña">


        <label for="perfil">Perfil</label>

        <select name="perfil" id="perfil" required>

            @foreach ($perfiles as $perfil)

                <option value="{{ $perfil['id'] }}"
                    @selected($usuario['perfil'] == $perfil['id'])>

                    {{ $perfil['nombre'] }}

                </option>

            @endforeach

        </select>


        <button type="button" disabled>
            Guardar cambios
        </button>

        <a href="{{ route('admin.usuarios.index') }}">
            Cancelar
        </a>

    </form>

</x-layouts.admin>