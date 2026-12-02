<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  <x-layouts.admin>

    <h1>Gestión de productos</h1>

    <a href="{{ route('admin.productos.create') }}">
        + Nuevo producto
    </a>

    <!-- FILTROS -->

    <form action="{{ route('admin.productos.index') }}"
          method="GET"
          class="filtros-admin">

        <label for="categoria">Categoría</label>

     <select name="subcategoria">

    <option value="">Todas las subcategorías</option>

    @foreach ($categorias as $categoria => $subcategorias)

        <optgroup label="{{ $categoria }}">

            @foreach ($subcategorias as $subcategoria)

                <option value="{{ $subcategoria }}"
                    @selected(request('subcategoria') == $subcategoria)>

                    {{ $subcategoria }}

                </option>

            @endforeach

        </optgroup>

    @endforeach

</select>


        <label for="subcategoria">Subcategoría</label>

        <select name="subcategoria" id="subcategoria">

            <option value="">Todas las subcategorías</option>

            @foreach ($categorias as $categoria => $subcategorias)

                <optgroup label="{{ $categoria }}">

                    @foreach ($subcategorias as $subcategoria)

                        <option value="{{ $subcategoria }}"
                            @selected(request('subcategoria') === $subcategoria)>

                            {{ $subcategoria }}

                        </option>

                    @endforeach

                </optgroup>

            @endforeach

        </select>


        <button type="submit">
            Filtrar
        </button>

        <a href="{{ route('admin.productos.index') }}">
            Limpiar filtros
        </a>

    </form>


    <!-- TABLA DE PRODUCTOS -->

    <p>{{ $productos->count() }} productos encontrados</p>

    <table class="tabla-productos">

        <thead>

            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Categoría</th>
                <th>Subcategoría</th>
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

                    <td>{{ $producto['descripcion'] }}</td>

                    <td>${{ $producto['precio'] }}</td>

                    <td>{{ $producto['categoria'] }}</td>

                    <td>{{ $producto['subcategoria'] }}</td>

                    <td>{{ $producto['marca'] }}</td>

                    <td>
                        {{ $producto['destacado'] ? 'Sí' : 'No' }}
                    </td>

                    <td>
                        {{ ($producto['activo'] ?? true)
                            ? 'Activo' : 'Inactivo' }}
                    </td>

                    <td class="acciones-producto">

                        <a href="{{ route('admin.productos.edit', $producto['id']) }}">
                            Modificar
                        </a>

                        <button type="button" disabled>

                            {{ ($producto['activo'] ?? true)
                                ? 'Inactivar' : 'Activar' }}

                        </button>

                        <a href="{{ route('admin.productos.comentarios', $producto['id']) }}">
                            Ver comentarios
                        </a>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="10">
                        No hay productos para mostrar.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</x-layouts.admin>
</body>
</html>