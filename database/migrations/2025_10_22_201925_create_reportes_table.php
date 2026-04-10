<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reportes', function (Blueprint $table) {
            $table->id();

            // Datos del proyecto
            $table->string('nombre_proyecto');
            $table->string('tipo_proyecto');

            // Datos personales
            $table->string('nombre_completo');
            $table->string('dni_ruc');
            $table->string('direccion');
            $table->string('telefono');

            // Flujo del terreno
            $table->boolean('tiene_medidas')->nullable();
            $table->string('archivo_topografico')->nullable();
            $table->date('fecha_cita')->nullable();

            // Relación con el usuario (cliente autenticado)
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('usuarios')->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reportes');
    }
};
