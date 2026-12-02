<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\ProductoService;

class ProductoController extends Controller
{
    //
     private ProductoService $productoService;

    public function __construct(ProductoService $productoService)
    {
        $this->productoService = $productoService;
    }

        public function index(Request $request)
    {
        $productos = $this->productoService->filtrarAdmin(
            $request->query('categoria'),
            $request->query('subcategoria')
        );

        return view('admin.productos.index', [
            'productos' => $productos,
            'categorias' => $this->productoService->listarCategorias(),
            'subcategorias' => $this->productoService->listarSubcategorias()
        ]);
    }

     public function create()
    {
        return view('admin.productos.create', [
            'categorias' => $this->productoService->listarCategorias(),
            'subcategorias' => $this->productoService->listarSubcategorias(),
            'marcas' => $this->productoService->listarMarcas()
        ]);
    }

    public function edit(int $producto)
    {
        $productoEncontrado = $this->productoService
                                   ->buscarPorId($producto);

        abort_if($productoEncontrado === null, 404);

        return view('admin.productos.edit', [
            'producto' => $productoEncontrado,
            'categorias' => $this->productoService->listarCategorias(),
            'subcategorias' => $this->productoService->listarSubcategorias(),
            'marcas' => $this->productoService->listarMarcas()
        ]);
    }
}
