<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = Usuario::with('rol')->latest()->get();
        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
        {
     $roles = \App\Models\Rol::all(); // O el modelo que uses para roles
    return view('usuarios.create', compact('roles'));
        }


 public function store(Request $request)
{
    $request->validate([
        'nombre' => 'required|string|max:100',
        'email' => 'required|email|unique:usuarios,email',
        'password' => 'required|min:6',
        'rol_id' => 'required|exists:roles,id', // ✅ aseguramos que busque en la tabla correcta
    ]);

    $usuario = new \App\Models\Usuario();
    $usuario->nombre = $request->nombre;
    $usuario->email = $request->email;
    $usuario->password = bcrypt($request->password);
    $usuario->rol_id = $request->rol_id;
    $usuario->save();

    return redirect()->route('usuarios.index')->with('success', 'Usuario creado correctamente.');
}


    public function edit(Usuario $usuario)
    {
        $roles = Rol::all();
        return view('usuarios.edit', compact('usuario', 'roles'));
    }

    public function update(Request $request, Usuario $usuario)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'email' => 'required|email|unique:usuarios,email,' . $usuario->id,
            'rol_id' => 'nullable|exists:roles,id',
        ]);

        $data = $request->only(['nombre', 'email', 'rol_id']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $usuario->update($data);

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(Usuario $usuario)
    {
        $usuario->delete();
        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente.');
    }
}
