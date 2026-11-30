<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProductoService;

class HomeController extends Controller
{
    //
      public function __construct(
        private ProductoService $productoService
    ) {}

    public function index(){
     $productosDestacados = $this->productoService
                                    ->listarDestacados();

        return view('home', [
            'productosDestacados' => $productosDestacados
        ]);
    }
}
