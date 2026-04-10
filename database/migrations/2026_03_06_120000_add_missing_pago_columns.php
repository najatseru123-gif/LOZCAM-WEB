<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pagos', function (Blueprint $table) {
            // Agregar columna archivo_voucher (nullable)
            $table->string('archivo_voucher')->nullable()->after('comprobante');
            
            // Agregar columna estado_sunat (nullable, default 'Pendiente')
            $table->string('estado_sunat')->nullable()->default('Pendiente')->after('archivo_voucher');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pagos', function (Blueprint $table) {
            $table->dropColumn(['archivo_voucher', 'estado_sunat']);
        });
    }
};

