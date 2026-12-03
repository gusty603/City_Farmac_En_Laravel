<?php

namespace App\Services;

class ComentarioService
{
    private ProductoService $productoService;

    public function __construct(ProductoService $productoService)
    {
        $this->productoService = $productoService;
    }

    public function listarComentarios()
    {
        return collect(config('catalogo.comentarios'));
    }

    public function buscarPorId(int $id)
    {
        return $this->listarComentarios()
            ->firstWhere('id', $id);
    }

    public function filtrarComentarios(
        ?string $estado,
        ?int $productoId
    )
    {
        $comentarios = $this->listarComentarios();

        // Filtrar por estado
        if ($estado === 'activo') {

            $comentarios = $comentarios
                ->where('activo', true);

        } elseif ($estado === 'inactivo') {

            $comentarios = $comentarios
                ->where('activo', false);
        }

        // Filtrar por producto
        if ($productoId !== null) {

            $comentarios = $comentarios
                ->where('producto_id', $productoId);
        }

        // Obtener el nombre del producto
        return $comentarios->map(function ($comentario) {

            $producto = $this->productoService
                ->buscarPorId($comentario['producto_id']);

            $comentario['producto_nombre'] =
                $producto['nombre'] ?? 'Producto no encontrado';

            return $comentario;

        })->sortByDesc('fecha')->values();
    }
}