<?php

namespace App\Services;

class ProductoService
{
    public function listarProductos()
    {
        return collect(config('catalogo.productos'));
    }

    public function listarDestacados()
    {
        return $this->listarProductos()
                    ->where('destacado', true)
                    ->take(6);
    }

}