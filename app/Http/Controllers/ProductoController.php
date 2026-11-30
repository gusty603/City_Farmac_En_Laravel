<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProductoService;

class ProductoController extends Controller
{
        public function __construct(
        private ProductoService $productoService
    ) {}

        public function home()
    {
        $productosDestacados = $this->productoService
                                    ->listarDestacados();

        return view('home', [
            'productosDestacados' => $productosDestacados
        ]);
    }

     public function index()
    {
        return view('productos.index');
    }
}
