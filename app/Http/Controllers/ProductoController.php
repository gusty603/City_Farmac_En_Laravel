<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProductoService;

class ProductoController extends Controller
{
        public function __construct(
        private ProductoService $productoService
    ) {}

        public function index()
    {
        $productos = $this->productoService
                                    ->listarProductos();

        return view('productos.index', [
            'productos' => $productos
        ]);
    }

    
}
