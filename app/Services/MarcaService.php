<?php

namespace App\Services;

class MarcaService
{
    public function listarMarcas()
    {
        return collect(config('catalogo.marcas'));
    }

    public function buscarPorId(int $id)
    {
        return $this->listarMarcas()
            ->firstWhere('id', $id);
    }

    public function listarActivas()
    {
        return $this->listarMarcas()
            ->where('activo', true)
            ->values();
    }
}