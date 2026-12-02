<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\MarcaService;

class MarcaController extends Controller
{
    private MarcaService $marcaService;

    public function __construct(MarcaService $marcaService)
    {
        $this->marcaService = $marcaService;
    }

    public function index()
    {
        return view('admin.marcas.index', [
            'marcas' => $this->marcaService->listarMarcas()
        ]);
    }

    public function create()
    {
        return view('admin.marcas.create');
    }

    public function edit(int $id)
    {
        $marca = $this->marcaService->buscarPorId($id);

        abort_if($marca === null, 404);

        return view('admin.marcas.edit', [
            'marca' => $marca
        ]);
    }
}