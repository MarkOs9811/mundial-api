<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('predicciones', function (Blueprint $table) {
            $table->id();

            // LLAVES FORÁNEAS: Conectan con la tabla users y partidos
            // onDelete('cascade') hace que si borras un usuario, se borren sus votos
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('partido_id')->constrained('partidos')->onDelete('cascade');

            // El pronóstico del estudiante
            $table->integer('goles_local');
            $table->integer('goles_visitante');

            // Aquí guardaremos si ganó 5, 3 o 0 puntos (se calcula cuando acaba el partido)
            $table->integer('puntos_ganados')->nullable();

            $table->timestamps();

            // REGLA DE ORO (Evita trampas): 
            // Un usuario solo puede tener UN voto por cada partido.
            $table->unique(['user_id', 'partido_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('predicciones');
    }
};
