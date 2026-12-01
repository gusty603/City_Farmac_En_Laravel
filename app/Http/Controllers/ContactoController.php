<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactoController extends Controller
{
    //
     public function index()
    {
        return view('contacto');
    }
     public function enviar(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'email' => 'required|email',
            'telefono' => 'required|string|max:30',
            'area' => 'required|in:ventas,administracion,atencion',
            'comentario' => 'required|string|max:1000'
        ]);

        return redirect()
            ->route('contacto')
            ->with('success', 'Su consulta fue enviada correctamente.');
    }
}
