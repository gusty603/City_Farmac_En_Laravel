<x-layouts.public>

    <section class="detalle-producto">

        <div class="informacion-producto">
            
            <h1>{{ $producto['nombre'] }}</h1>

            <p>Marca: {{ $producto['marca_nombre'] }}</p>

            <p>Categoría: {{ $producto['categoria_nombre'] }}</p>

            <p>Subcategoría: {{ $producto['subcategoria_nombre'] }}</p>

            <p>Ranking: {{ $producto['ranking'] }}/5</p>

            <h2 class="precio">
                ${{ number_format($producto['precio'], 0, ',', '.') }}
            </h2>

            <p>
                {{ $producto['descripcion'] ?? 'Sin descripción disponible' }}
            </p>

            @if ($producto['destacado'])
                <span class="etiqueta-destacado">
                    Producto destacado
                </span>
            @endif

            <a href="{{ route('productos.index') }}"
               class="btn-volver">
                Volver al catálogo
            </a>

        </div>

    </section>

</x-layouts.public>