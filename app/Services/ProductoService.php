<?php

namespace App\Services;

class ProductoService
{
    public function listarProductos()
    {$marcas = collect(config('catalogo.marcas'))
                ->keyBy('id');

    $categorias = collect(config('catalogo.categorias'))
                ->keyBy('id');

    return collect(config('catalogo.productos'))
        ->map(function ($producto) use ($marcas, $categorias) {

            // Obtener nombre de la marca
            $producto['marca_nombre'] =
                $marcas->get($producto['marca'])['nombre']
                ?? 'Sin marca';

            // Obtener nombre de la categoría
            $producto['categoria_nombre'] =
                $categorias->get($producto['categoria'])['nombre']
                ?? 'Sin categoría';

            // Obtener nombre de la subcategoría
            $producto['subcategoria_nombre'] =
                $categorias->get($producto['subcategoria'])['nombre']
                ?? 'Sin subcategoría';

            return $producto;
        
            });
    }

    public function listarDestacados()
    {
       return $this->listarProductos()
                    ->where('destacado', true)
                    ->take(6)
                    ->values();
    }

     public function listarCategorias()
    {
        return collect(config('catalogo.categorias'))
        ->whereNull('padre_id')
        ->values();;
    }

        public function listarMarcas()
    {
        return collect(config('catalogo.marcas'))
                ->sortBy('nombre')
                ->values();
    }
    
    public function buscarPorId(int $id)
    {
        return $this->listarProductos()
                    ->firstWhere('id', $id);
    }

 public function filtrarProductos(
        ?string $categoria = null,
        ?string $subcategoria = null,
        ?string $marca = null,
        ?string $orden = 'destacados'
    )
    {
        $productos = $this->listarProductos();
        // Filtrar por categoría
        if ($categoria) {
            $productos = $productos
                ->where('categoria', $categoria);
        }

        // Filtrar por subcategoría
        if ($subcategoria) {
            $productos = $productos
                ->where('subcategoria', $subcategoria);
        }

        // Filtrar por marca
        if ($marca) {
            $productos = $productos
                ->where('marca', $marca);
        }

        // Ordenar productos
        $productos = match ($orden) {

            'ranking' => $productos
                ->sortByDesc( fn($producto) => (float) $producto['ranking']),

            'az' => $productos
                ->sortBy('nombre', SORT_NATURAL | SORT_FLAG_CASE),

            'za' => $productos
                ->sortByDesc('nombre', SORT_NATURAL | SORT_FLAG_CASE),

            default => $productos
                ->sortByDesc('destacado')
        };

        return $productos->values();
    }

    public function listarSubcategorias()
{
   return collect(config('catalogo.categorias'))
                ->whereNotNull('padre_id')
                ->sortBy('nombre')
                ->values();
}

public function listarComentarios(int $id)
{
    $producto = $this->buscarPorId($id);

    return $producto['comentarios'] ?? [];
}

public function filtrarAdmin(
    ?string $categoria,
    ?string $subcategoria
)
{
    return $this->filtrarProductos(
        $categoria,
        $subcategoria,
        null,
        null
    );
}
}