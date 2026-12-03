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
    $categoria = $request->integer('categoria');
    $subcategoria = $request->integer('subcategoria');
    $marca = $request->integer('marca');
    $orden = $request->input('orden', 'destacados');

    $productos = $this->productoService->filtrarProductos(
        $categoria,
        $subcategoria,
        $marca,
        $orden
    );

    $categorias = config('catalogo.categorias');
    $marcas = config('catalogo.marcas');

    return view('productos.index', [
        'productos' => $productos,
        'categorias' => $categorias,
        'marcas' => $marcas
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
