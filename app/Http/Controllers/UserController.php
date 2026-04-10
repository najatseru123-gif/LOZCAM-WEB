<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Mail\CuentaAprobadaMail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\Auth\Events\Registered;


class UserController extends Controller
{
    /**
     * Mostrar todos los usuarios
     */
    public function index()
    {
        $usuarios = User::all();
        return view('user.index', compact('usuarios'));
    }

    /**
     * Mostrar formulario de creación de usuario
     */
    public function create()
    {
        $roles = Rol::all();
        return view('usuarios.create', compact('roles'));
    }

    /**
     * Guardar un nuevo usuario (registro)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:usuarios,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
'rol_id' => ['required', 'integer', 'exists:roles,id'],
        ]);

        $estado = 'activo';

        // Crear usuario
        $user = \App\Models\User::create([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'rol_id' => $request->rol_id,
            'estado' => $estado,
        ]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado correctamente.');

    }


    /**
     * Mostrar usuarios pendientes de aprobación
     */
    public function pendientes()
    {
        $pendientes = User::where('estado', 'pendiente')->get();
        return view('usuarios.pendientes', compact('pendientes'));
    }

    /**
     * Aprobar usuario pendiente
     */
    public function aprobar(Request $request, $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'rol_id' => 'required|in:1,2,3',
    ]);

    $user->rol_id = $request->rol_id;
    $user->estado = 'activo';
    $user->email_verified_at = now();
    $user->save();

    try {
        // 📩 Enviar correo de notificación elegante
        Mail::to($user->email)->send(new CuentaAprobadaMail($user));
    } catch (\Exception $e) {
        \Log::error('Error al enviar correo de aprobación: ' . $e->getMessage());
    }

    return redirect()->route('usuarios.pendientes')
        ->with('success', 'Usuario aprobado correctamente. Se envió el correo de confirmación.');
}


    /**
     * Mostrar un usuario específico
     */
    public function show($id)
    {
        $usuario = User::findOrFail($id);
        return view('usuarios.show', compact('usuario'));
    }

    /**
     * Mostrar formulario para editar un usuario
     */
    public function edit($id)
    {
        $usuario = User::findOrFail($id);
        return view('usuarios.edit', compact('usuario'));
    }

    /**
     * Actualizar un usuario
     */
    public function update(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:usuarios,email,' . $usuario->id,
            'rol_id' => 'nullable|integer',
            'estado' => 'required|in:activo,pendiente',
        ]);

        $usuario->update($request->all());

        // ✅ CORREGIDO
        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }

    /**
     * Eliminar un usuario
     */
    public function destroy($id)
    {
        $usuario = User::findOrFail($id);
        $usuario->delete();

        // ✅ CORREGIDO
        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente.');
    }
}
