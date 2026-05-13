<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function show()
    {
        $usuario = auth()->user();

        return view('perfil', compact('usuario'));
    }

    public function update(Request $request)
    {
        $usuario = auth()->user();

        $request->validate([
            'nombre'   => 'required|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'foto'     => 'nullable|image|max:2048'
        ]);

        $usuario->nombre = $request->nombre;
        $usuario->telefono = $request->telefono;

        if ($request->hasFile('foto')) {
            $ruta = $request->file('foto')->store('fotos', 'public');
            $usuario->foto = $ruta;
        }

        $usuario->save();

        return back()->with('success', 'Perfil actualizado correctamente.');
    }
}
