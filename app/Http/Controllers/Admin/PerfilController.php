<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PerfilService;

class PerfilController extends Controller
{
    private PerfilService $perfilService;

    public function __construct(PerfilService $perfilService)
    {
        $this->perfilService = $perfilService;
    }

    public function index()
    {
        return view('admin.perfiles.index', [
            'perfiles' => $this->perfilService
                ->listarPerfiles()
        ]);
    }

    public function create()
    {
        return view('admin.perfiles.create', [
            'permisos' => $this->perfilService
                ->listarPermisos()
        ]);
    }

    public function edit(int $id)
    {
        $perfil = $this->perfilService
            ->buscarPorId($id);

        abort_if($perfil === null, 404);

        return view('admin.perfiles.edit', [
            'perfil' => $perfil,

            'permisos' => $this->perfilService
                ->listarPermisos()
        ]);
    }
}