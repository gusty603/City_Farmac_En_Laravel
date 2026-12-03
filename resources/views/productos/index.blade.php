<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     @vite('resources/css/productos.css') 
    <title>Document</title>
</head>
<body>
  <x-layouts.public>

    <h1>Listado de productos</h1>

    <div class="catalogo-productos">

        <!-- MENÚ DE CATEGORÍAS -->

        <aside class="menu-categorias">

            <h2>Categorías</h2>

            <a href="{{ route('productos.index') }}">
                Todos los productos
            </a>

            @foreach ($categorias as $categoria)
               @if ($categoria['padre_id'] == null && $categoria['activo'])

                <details @if(request('categoria') == $categoria['id']) open @endif>

                    <summary>{{ $categoria ['nombre']}}</summary>

                    <ul>

                        <li>
                            <a href="{{ route('productos.index', [
                            'categoria' => $categoria['id'],
                             'marca' => request('marca'),
                            'orden' => request('orden')
                        ]) }}">
                                Ver todos
                            </a>
                        </li>
  @foreach ($categorias as $subcategoria)
              @if ($subcategoria['padre_id'] == $categoria['id'] && $subcategoria['activo'])

                            <li>
                                <a href="{{ route('productos.index', [
                                'categoria' => $categoria['id'],
                                'subcategoria' => $subcategoria['id'],
                                 'marca' => request('marca'),
                                    'orden' => request('orden')
                                ]) }}">

                                    {{ $subcategoria['nombre'] }}

                                </a>
                            </li>
  @endif
                        @endforeach

                    </ul>

                </details>
  @endif
            @endforeach

        </aside>


        <!-- CONTENIDO DEL CATÁLOGO -->

        <section class="contenido-catalogo">

            <!-- FILTROS -->

            <form action="{{ route('productos.index') }}"
                  method="GET"
                  class="filtros-productos">

                <input type="hidden"
                       name="categoria"
                       value="{{ request('categoria') }}">

                <input type="hidden"
                       name="subcategoria"
                       value="{{ request('subcategoria') }}">

                <label for="marca">Marca</label>

                <select name="marca" id="marca">

                    <option value="">Todas las marcas</option>

                    @foreach ($marcas as $marca)

                     @if ($marca['activo'])
                        <option value="{{ $marca['id'] }}"
                            @selected(request('marca') == $marca['id'])>

                            {{ $marca['nombre'] }}

                        </option>
     @endif
                    @endforeach

                </select>


                <label for="orden">Ordenar por</label>

                <select name="orden" id="orden">

                    <option value="destacados"
                        @selected(request('orden', 'destacados') == 'destacados')>
                        Destacados
                    </option>

                    <option value="ranking"
                        @selected(request('orden') == 'ranking')>
                        Ranqueados mayor a menor
                    </option>

                    <option value="az"
                        @selected(request('orden') == 'az')>
                        A-Z
                    </option>

                    <option value="za"
                        @selected(request('orden') == 'za')>
                        Z-A
                    </option>

                </select>

                <button type="submit">
                    Filtrar
                </button>

                <a href="{{ route('productos.index') }}">
                    Limpiar filtros
                </a>

            </form>


            <p>{{ $productos->count() }} productos encontrados</p>


            <!-- GRILLA DE PRODUCTOS -->

            <div class="grilla-productos">

                @forelse ($productos as $producto)

                    <x-tarjeta-producto :producto="$producto" />

                @empty

                    <p>No hay productos para mostrar</p>

                @endforelse

            </div>

        </section>

    </div>

</x-layouts.public>
</body>
</html>