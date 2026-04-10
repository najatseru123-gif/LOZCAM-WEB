<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asignaciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('obra_id');
            $table->unsignedBigInteger('usuario_id');
            $table->string('rol_asignado')->nullable();
            $table->date('fecha_asignacion')->nullable();
            $table->string('estado')->default('Activo');
            $table->timestamps();

            // Llaves foráneas
            $table->foreign('obra_id')->references('id')->on('obras')->onDelete('cascade');
            $table->foreign('usuario_id')->references('id')->on('usuarios')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asignaciones');
    }
};
