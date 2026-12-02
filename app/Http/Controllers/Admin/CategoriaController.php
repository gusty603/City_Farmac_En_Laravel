<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CategoriaService;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    private CategoriaService $categoriaService;

    public function __construct(CategoriaService $categoriaService)
    {
        $this->categoriaService = $categoriaService;
    }

    public function index(Request $request)
    {
        $padreId = $request->query('padre');

        $categoriaPadre = null;

        if ($padreId !== null) {

            $categoriaPadre = $this->categoriaService
                ->buscarPorId((int) $padreId);

            abort_if($categoriaPadre === null, 404);

            $categorias = $this->categoriaService
                ->listarSubcategorias((int) $padreId);

        } else {

            $categorias = $this->categoriaService
                ->listarPrincipales();
        }

        return view('admin.categorias.index', [
            'categorias' => $categorias,
            'categoriaPadre' => $categoriaPadre
        ]);
    }

    public function create()
    {
        return view('admin.categorias.create', [
            'categoriasPadre' => $this->categoriaService
                ->listarPrincipales()
        ]);
    }

    public function edit(int $id)
    {
        $categoria = $this->categoriaService
            ->buscarPorId($id);

        abort_if($categoria === null, 404);

        return view('admin.categorias.edit', [
            'categoria' => $categoria,
            'categoriasPadre' => $this->categoriaService
                ->listarPrincipales()
                ->where('id', '!=', $id)
        ]);
    }
}