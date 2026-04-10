<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // PG/SQLite compatible: recreates table preserving sequences/autoincrement
        // Reset PG sequence if needed: ALTER SEQUENCE pagos_id_seq RESTART WITH 1;

        // 1. Obtener los datos actuales
        $pagos = DB::table('pagos')->get();
        
        // 2. Eliminar la tabla
        Schema::dropIfExists('pagos');
        
        // 3. Recrear la tabla con la nueva estructura
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('reporte_id'); // Cambiado de proyecto_id
            $table->decimal('monto', 10, 2);
            $table->string('metodo_pago');
            $table->string('numero_operacion')->nullable();
            $table->string('comprobante')->nullable();
            $table->timestamp('fecha_pago');
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('usuarios')->onDelete('cascade');
            $table->foreign('reporte_id')->references('id')->on('reportes')->onDelete('cascade');
        });
        
        // 4. Restaurar los datos (mapeando proyecto_id a reporte_id)
        foreach ($pagos as $pago) {
            DB::table('pagos')->insert([
                'user_id' => $pago->user_id,
                'reporte_id' => $pago->proyecto_id, // Los datos原来的 proyecto_id ahora son reporte_id
                'monto' => $pago->monto,
                'metodo_pago' => $pago->metodo_pago,
                'numero_operacion' => $pago->numero_operacion,
                'comprobante' => $pago->comprobante,
                'fecha_pago' => $pago->fecha_pago,
                'created_at' => $pago->created_at,
                'updated_at' => $pago->updated_at,
            ]);
        }
    }

    public function down(): void
    {
        // Revertir: restaurar proyecto_id
        $pagos = DB::table('pagos')->get();
        
        Schema::dropIfExists('pagos');
        
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('proyecto_id');
            $table->decimal('monto', 10, 2);
            $table->string('metodo_pago');
            $table->string('numero_operacion')->nullable();
            $table->string('comprobante')->nullable();
            $table->timestamp('fecha_pago');
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('usuarios')->onDelete('cascade');
            $table->foreign('proyecto_id')->references('id')->on('obras')->onDelete('cascade');
        });
        
        foreach ($pagos as $pago) {
            DB::table('pagos')->insert([
                'user_id' => $pago->user_id,
                'proyecto_id' => $pago->reporte_id,
                'monto' => $pago->monto,
                'metodo_pago' => $pago->metodo_pago,
                'numero_operacion' => $pago->numero_operacion,
                'comprobante' => $pago->comprobante,
                'fecha_pago' => $pago->fecha_pago,
                'created_at' => $pago->created_at,
                'updated_at' => $pago->updated_at,
            ]);
        }
    }
};

