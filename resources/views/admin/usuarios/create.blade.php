<x-layouts.admin>

    <h1>Nuevo usuario</h1>

    <form class="formulario-usuario">

        <label for="nombre">Nombre</label>

        <input type="text"
               name="nombre"
               id="nombre"
               required>


        <label for="email">Email</label>

        <input type="email"
               name="email"
               id="email"
               required>


        <label for="password">Contraseña</label>

        <input type="password"
               name="password"
               id="password"
               autocomplete="new-password"
               required>


        <label for="perfil">Perfil</label>

        <select name="perfil" id="perfil" required>

            <option value="">
                Seleccione un perfil
            </option>

            @foreach ($perfiles as $perfil)

                <option value="{{ $perfil['id'] }}">
                    {{ $perfil['nombre'] }}
                </option>

            @endforeach

        </select>


        <button type="button" disabled>
            Guardar usuario
        </button>

        <a href="{{ route('admin.usuarios.index') }}">
            Cancelar
        </a>

    </form>

</x-layouts.admin>