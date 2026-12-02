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
    $productos = $this->productoService->filtrarProductos(
        $request->input('categoria'),
        $request->input('subcategoria'),
        $request->input('marca'),
        $request->input('orden', 'destacados')
    );

    return view('productos.index', [
        'productos' => $productos,
        'categorias' => $this->productoService->obtenerCategorias(),
        'marcas' => $this->productoService->obtenerMarcas()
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
