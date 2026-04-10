<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ResetPasswordController extends Controller
{
    // ✅ Mostrar formulario de restablecimiento de contraseña
    public function showResetForm(Request $request, $token = null)
    {
        // Aquí enviamos tanto el token como el email a la vista
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    // ✅ Procesar el cambio de contraseña
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:usuarios,email',
            'password' => 'required|min:8|confirmed',
            'token' => 'required'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Buscar el token
        $resetRecord = DB::table('password_resets')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$resetRecord) {
            return back()->with('error', 'El token no es válido o ha expirado.');
        }

        // Actualizar la contraseña del usuario
        DB::table('usuarios')
            ->where('email', $request->email)
            ->update(['password' => Hash::make($request->password)]);

        // Eliminar el token ya utilizado
        DB::table('password_resets')->where('email', $request->email)->delete();

        return redirect('/login')->with('status', 'Tu contraseña ha sido restablecida correctamente.');
    }
}
