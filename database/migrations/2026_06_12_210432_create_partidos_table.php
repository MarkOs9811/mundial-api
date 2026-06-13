<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partidos', function (Blueprint $table) {
            $table->id();
            $table->string('equipo_local');
            $table->string('equipo_visitante');
            // --- NUEVOS CAMPOS ---
            $table->string('logo_local');      // URL del logo
            $table->string('logo_visitante');  // URL del logo
            $table->string('grupo');           // Ej: "Grupo A", "Octavos", etc.
            // ---------------------
            $table->dateTime('fecha_inicio');
            $table->string('estado')->default('Programado');
            $table->integer('goles_local_real')->nullable();
            $table->integer('goles_visitante_real')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partidos');
    }
};
