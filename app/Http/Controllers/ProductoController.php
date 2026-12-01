<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProductoService;

class ProductoController extends Controller
{
        public function __construct(
        private ProductoService $productoService
    ) {}

      public function index(Request $request)
    {
        $categoria = $request->query('categoria');
        $subcategoria = $request->query('subcategoria');
        $marca = $request->query('marca');
        $orden = $request->query('orden', 'destacados');

        $productos = $this->productoService
            ->filtrarProductos(
                $categoria,
                $subcategoria,
                $marca,
                $orden
            );

        $categorias = $this->productoService
            ->listarCategorias();

        $marcas = $this->productoService
            ->listarMarcas();

        return view('productos.index', [
            'productos' => $productos,
            'categorias' => $categorias,
            'marcas' => $marcas,
            'categoriaSeleccionada' => $categoria,
            'subcategoriaSeleccionada' => $subcategoria,
            'marcaSeleccionada' => $marca,
            'ordenSeleccionado' => $orden
        ]);
    }

     public function show(int $id)
    {
        $producto = $this->productoService
                         ->buscarPorId($id);

        abort_if($producto === null, 404);

        return view('productos.show', [
            'producto' => $producto
        ]);
    }
}
