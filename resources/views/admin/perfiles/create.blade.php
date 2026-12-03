<x-layouts.admin>

    <h1>Nuevo perfil</h1>

    <form class="formulario-perfil">

        <label for="nombre">Nombre del perfil</label>

        <input type="text"
               name="nombre"
               id="nombre"
               required>

        <h3>Permisos de acceso</h3>

        <div class="lista-permisos">

            @foreach ($permisos as $permiso)

                <label class="permiso-item">

                    <input type="checkbox"
                           name="permisos[]"
                           value="{{ $permiso['id'] }}">

                    {{ $permiso['nombre'] }}

                </label>

            @endforeach

        </div>

        <button type="button" disabled>
            Guardar perfil
        </button>

        <a href="{{ route('admin.perfiles.index') }}">
            Cancelar
        </a>

    </form>

</x-layouts.admin>