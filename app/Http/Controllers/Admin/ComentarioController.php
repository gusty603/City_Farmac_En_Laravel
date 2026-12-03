<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ComentarioService;
use Illuminate\Http\Request;

class ComentarioController extends Controller
{
    private ComentarioService $comentarioService;

    public function __construct(
        ComentarioService $comentarioService
    )
    {
        $this->comentarioService = $comentarioService;
    }

    public function index(Request $request)
    {
        $estado = $request->query('estado');

        $productoId = $request->filled('producto')
            ? $request->integer('producto')
            : null;

        $comentarios = $this->comentarioService
            ->filtrarComentarios($estado, $productoId);

        return view('admin.comentarios.index', [
            'comentarios' => $comentarios
        ]);
    }
}