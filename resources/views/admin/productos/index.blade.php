<x-layouts.admin>

    <h1>Gestión de productos</h1>

    @if (session('success'))
        <x-aviso tipo="exito">
            {{ session('success') }}
        </x-aviso>
    @endif

    <a href="{{ route('admin.productos.create') }}">
        + Nuevo producto
    </a>

    <!-- Filtros -->

    <form action="{{ route('admin.productos.index') }}" method="GET">

        <select name="categoria">

            <option value="">Todas las categorías</option>

            @foreach ($categorias as $categoria)

                <option value="{{ $categoria['id'] }}"
                    @selected(request('categoria') == $categoria['id'])>

                    {{ $categoria['nombre'] }}

                </option>

            @endforeach

        </select>

        <select name="subcategoria">

            <option value="">Todas las subcategorías</option>

            @foreach ($subcategorias as $subcategoria)

                <option value="{{ $subcategoria['id'] }}"
                    @selected(request('subcategoria') == $subcategoria['id'])>

                    {{ $subcategoria['nombre'] }}

                </option>

            @endforeach

        </select>

        <button type="submit">Filtrar</button>

        <a href="{{ route('admin.productos.index') }}">
            Limpiar filtros
        </a>

    </form>

    <!-- Tabla de productos -->

    <table class="tabla-productos">

        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Categoría</th>
                <th>Marca</th>
                <th>Destacado</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($productos as $producto)

                <tr>

                    <td>{{ $producto['id'] }}</td>
                    <td>{{ $producto['nombre'] }}</td>
                    <td>${{ $producto['precio'] }}</td>
                    <td>{{ $producto['categoria'] }}</td>
                    <td>{{ $producto['marca'] }}</td>

                    <td>
                        {{ $producto['destacado'] ? 'Sí' : 'No' }}
                    </td>

                    <td>
                        {{ $producto['activo'] ? 'Activo' : 'Inactivo' }}
                    </td>

                    <td>

                        <a href="{{ route('admin.productos.edit', $producto['id']) }}">
                            Modificar
                        </a>

                        <form method="POST"
                            action="{{ route('admin.productos.estado', $producto['id']) }}">

                            @csrf
                            @method('PATCH')

                            <button type="submit">
                                {{ $producto['activo'] ? 'Inactivar' : 'Activar' }}
                            </button>

                        </form>

                        <a href="{{ route('admin.productos.comentarios', $producto['id']) }}">
                            Ver comentarios
                        </a>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="8">
                        No hay productos para mostrar.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</x-layouts.admin>