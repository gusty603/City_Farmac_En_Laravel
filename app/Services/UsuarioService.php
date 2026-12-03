<?php

namespace App\Services;

class UsuarioService
{
    private PerfilService $perfilService;
 public function __construct(PerfilService $perfilService)
{
    $this->perfilService = $perfilService;
}  
    public function listarUsuarios()
    {
        return collect(config('catalogo.usuarios'))
        ->map(function ($usuario) {

            $perfil = $this->perfilService
                ->buscarPorId($usuario['perfil']);

            $usuario['perfil_nombre'] =
                $perfil['nombre'] ?? 'Sin perfil';

            return $usuario;
        }); 
    }

    public function buscarPorId(int $id)
    {
        return $this->listarUsuarios()
            ->firstWhere('id', $id);
    }

    public function listarPerfiles()
    {
     return $this->perfilService->listarActivos();
}
    

    public function listarActivos()
    {
        return $this->listarUsuarios()
            ->where('activo', true)
            ->values();
    }
}