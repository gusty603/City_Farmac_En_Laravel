<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    //
      public function ingresar(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        return redirect()->route('admin.dashboard');
    }
    
    public function registrar(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed'
        ]);

        return redirect()
            ->route('login')
            ->with('status', 'Registro realizado correctamente.');
    }
}
