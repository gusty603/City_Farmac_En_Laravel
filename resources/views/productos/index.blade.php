<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <x-layouts.public>

    <h1>Listado de productos</h1>

     <div class="catalogo">

        <!-- MENÚ LATERAL -->
        <aside class="filtros">

            <h2>Categorías</h2>

            <a href="{{ route('productos.index', request()->only('marca', 'orden')) }}">
                Todas las categorías
            </a>

            @foreach ($categorias as $categoria => $subcategorias)

                <details @if($categoriaSeleccionada === $categoria) open @endif>

                    <summary>{{ $categoria }}</summary>

                    <a href="{{ route('productos.index', array_merge(
                        request()->only('marca', 'orden'),
                        ['categoria' => $categoria]
                    )) }}">
                        Ver todos
                    </a>

                    @foreach ($subcategorias as $subcategoria)

                        <a href="{{ route('productos.index', array_merge(
                            request()->only('marca', 'orden'),
                            [
                                'categoria' => $categoria,
                                'subcategoria' => $subcategoria
                            ]
                        )) }}">
                            {{ $subcategoria }}
                        </a>

                    @endforeach

                </details>

            @endforeach

            <h2>Filtros</h2>

            <form action="{{ route('productos.index') }}"
                  method="GET">

                <input type="hidden"
                       name="categoria"
                       value="{{ $categoriaSeleccionada }}">

                <input type="hidden"
                       name="subcategoria"
                       value="{{ $subcategoriaSeleccionada }}">

                <label for="marca">Marca</label>

                <select name="marca" id="marca">

                    <option value="">Todas las marcas</option>

                    @foreach ($marcas as $marca)

                        <option value="{{ $marca }}"
                            @selected($marcaSeleccionada === $marca)>

                            {{ $marca }}

                        </option>

                    @endforeach

                </select>

                <label for="orden">Ordenar por</label>

                <select name="orden" id="orden">

                    <option value="destacados"
                        @selected($ordenSeleccionado === 'destacados')>
                        Destacados
                    </option>

                    <option value="ranking"
                        @selected($ordenSeleccionado === 'ranking')>
                        Ranqueados mayor a menor
                    </option>

                    <option value="az"
                        @selected($ordenSeleccionado === 'az')>
                        A-Z
                    </option>

                    <option value="za"
                        @selected($ordenSeleccionado === 'za')>
                        Z-A
                    </option>

                </select>

                <button type="submit">
                    Aplicar filtros
                </button>

                <a href="{{ route('productos.index') }}">
                    Limpiar filtros
                </a>

            </form>

        </aside>

        <!-- LISTADO DE PRODUCTOS -->
        <section class="listado-productos">

            <p>{{ $productos->count() }} productos encontrados</p>

            <div class="grilla-productos">

                @forelse ($productos as $producto)

                    <x-tarjeta-producto :producto="$producto" />

                @empty

                    <p class="estado-vacio">
                        No hay productos para mostrar
                    </p>

                @endforelse

            </div>

        </section>

    </div>


</x-layouts.public>
</body>
</html>