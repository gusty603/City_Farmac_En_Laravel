<?php

namespace App\Services;

class CategoriaService
{
    public function listarCategorias()
    {
        return collect(config('catalogo.categorias'));
    }

    public function listarPrincipales()
    {
        return $this->listarCategorias()
            ->whereNull('padre_id')
            ->values();
    }

    public function listarSubcategorias(int $padreId)
    {
        return $this->listarCategorias()
            ->where('padre_id', $padreId)
            ->values();
    }

    public function buscarPorId(int $id)
    {
        return $this->listarCategorias()
            ->firstWhere('id', $id);
    }
}