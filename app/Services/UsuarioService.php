<?php

namespace App\Services;

class UsuarioService
{
    public function listarUsuarios()
    {
        return collect(config('catalogo.usuarios'));
    }

    public function buscarPorId(int $id)
    {
        return $this->listarUsuarios()
            ->firstWhere('id', $id);
    }

    public function listarPerfiles()
    {
        return collect(config('catalogo.perfiles'));
    }

    public function listarActivos()
    {
        return $this->listarUsuarios()
            ->where('activo', true)
            ->values();
    }
}