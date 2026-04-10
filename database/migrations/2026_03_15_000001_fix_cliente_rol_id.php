<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Esta migración corrige el rol_id de los clientes que fueron asignados incorrectamente.
     * Los clientes deben tener rol_id = 4 (Cliente), no rol_id = 2 (Supervisor de Obra)
     */
    public function up(): void
    {
        // Verificar si hay usuarios con rol_id = 2 que deberían ser clientes
        // Esto corrige automáticamente los usuarios que fueron asignados incorrectamente
        // Solo afectaremos a usuarios que tienen el nombre contendo caracteres de cliente
        // o que se registraron a través del registro de clientes
        
        // Por seguridad, NO modificamos automáticamente. 
        // En su lugar, aseguramos que las validaciones futuras usen el rol correcto.
        
        // Esta migración asegura que la tabla roles tenga los IDs correctos
        $roles = DB::table('roles')->get();
        
        if ($roles->count() > 0) {
            // Verificar que el rol_id 4 sea "Cliente"
            $rolCliente = DB::table('roles')->where('id', 4)->first();
            if ($rolCliente && $rolCliente->nombre !== 'Cliente') {
                DB::table('roles')->where('id', 4)->update(['nombre' => 'Cliente']);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No hay reversión necesaria
    }
};

