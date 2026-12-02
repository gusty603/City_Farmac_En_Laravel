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

}
