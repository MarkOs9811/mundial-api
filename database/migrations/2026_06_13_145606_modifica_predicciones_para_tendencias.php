<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('predicciones', function (Blueprint $table) {
            // 1. Agregamos las nuevas columnas
            $table->string('tipo_voto')->default('MARCADOR')->after('partido_id');
            $table->string('tendencia_predicha')->nullable()->after('tipo_voto');

            // 2. Hacemos que los goles puedan estar vacíos (NULL)
            $table->integer('goles_local')->nullable()->change();
            $table->integer('goles_visitante')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('predicciones', function (Blueprint $table) {
            $table->dropColumn(['tipo_voto', 'tendencia_predicha']);
            $table->integer('goles_local')->nullable(false)->change();
            $table->integer('goles_visitante')->nullable(false)->change();
        });
    }
};
