<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pagos')) {
            Schema::create('pagos', function (Blueprint $table) {
                $table->id();

                // Cliente puede pagar antes de que exista la obra
                $table->foreignId('proyecto_id')->nullable()->constrained('obras')->nullOnDelete();
                $table->foreignId('cliente_id')->constrained('usuarios')->onDelete('cascade');

                $table->string('nro_operacion');
                $table->decimal('monto', 10, 2);
                $table->string('archivo_voucher');
$table->string('estado_sunat', 20)->default('Pendiente');

                // Datos de comprobante
                $table->string('hash_cdr')->nullable();
                $table->text('mensaje_sunat')->nullable();
                $table->string('boleta_pdf')->nullable();
                $table->string('boleta_xml')->nullable();
                $table->string('boleta_cdr')->nullable();

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
