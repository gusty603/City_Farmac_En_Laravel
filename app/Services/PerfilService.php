<?php

namespace App\Services;

class PerfilService
{
    public function listarPerfiles()
    {
        return collect(config('catalogo.perfiles'));
    }

    public function listarPermisos()
    {
        return collect(config('catalogo.permisos'));
    }

    public function buscarPorId(int $id)
    {
        return $this->listarPerfiles()
            ->firstWhere('id', $id);
    }

    public function listarActivos()
    {
        return $this->listarPerfiles()
            ->where('activo', true)
            ->values();
    }

    public function obtenerPermisosPerfil(int $id)
    {
        $perfil = $this->buscarPorId($id);

        if ($perfil === null) {
            return collect();
        }

        return $this->listarPermisos()
            ->whereIn('id', $perfil['permisos'])
            ->values();
    }
}