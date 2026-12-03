<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\UsuarioService;

class UsuarioController extends Controller
{
    private UsuarioService $usuarioService;

    public function __construct(UsuarioService $usuarioService)
    {
        $this->usuarioService = $usuarioService;
    }

    public function index()
    {
        return view('admin.usuarios.index', [
            'usuarios' => $this->usuarioService
                ->listarUsuarios()
        ]);
    }

    public function create()
    {
        return view('admin.usuarios.create', [
            'perfiles' => $this->usuarioService
                ->listarPerfiles()
        ]);
    }

    public function edit(int $id)
    {
        $usuario = $this->usuarioService
            ->buscarPorId($id);

        abort_if($usuario === null, 404);

        return view('admin.usuarios.edit', [
            'usuario' => $usuario,
            'perfiles' => $this->usuarioService
                ->listarPerfiles()
        ]);
    }
}