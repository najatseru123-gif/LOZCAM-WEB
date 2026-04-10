<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reportes', function (Blueprint $table) {
            if (!Schema::hasColumn('reportes', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable();

                // ✅ Clave foránea conectada con la tabla 'usuarios'
                $table->foreign('user_id')
                      ->references('id')
                      ->on('usuarios')
                      ->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reportes', function (Blueprint $table) {
            if (Schema::hasColumn('reportes', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
        });
    }
};

