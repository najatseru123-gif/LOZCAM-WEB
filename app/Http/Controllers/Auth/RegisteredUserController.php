<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    /**
     * Muestra el formulario de registro.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Guarda un nuevo usuario en la base de datos.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:usuarios,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'tipo_usuario' => ['required', 'string', 'in:cliente,empleado'],
        ]);

        return DB::transaction(function () use ($request) {
            // Valores por defecto
            $rol_id = null;
            $rol_id = $request->input('tipo_usuario') === 'cliente' ? 2 : 3;
            $estado = 'activo';

            // ✅ Verifica antes de crear (debug opcional)
            if (is_null($rol_id)) {
                throw ValidationException::withMessages(['tipo_usuario' => 'Debe seleccionar un tipo de usuario válido.']);
            }

            // Crear usuario
            $user = User::create([
                'nombre' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'rol_id' => $rol_id,
                'estado' => $estado,
            ]);

            $user->forceFill(['email_verified_at' => now()])->save();

            Auth::login($user);

            return redirect(RouteServiceProvider::HOME);
        });
    }

}
