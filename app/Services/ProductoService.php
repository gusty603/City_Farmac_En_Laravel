<?php

namespace App\Services;

class ProductoService
{
    public function listarProductos()
    {
         $marcas = collect(config('catalogo.marcas'))
                    ->keyBy('id');

        return collect(config('catalogo.productos'))
            ->map(function ($producto) use ($marcas) {

                $producto['marca_nombre'] =
                    $marcas->get($producto['marca'])['nombre']
                    ?? 'Sin marca';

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