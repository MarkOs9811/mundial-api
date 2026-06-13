<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partido extends Model
{
    protected $guarded = [];
    protected $fillable = [
        'id',
        'equipo_local',
        'equipo_visitante',
        'logo_local',
        'logo_visitante',
        'grupo',
        'fecha_inicio',
        'estado',
        'goles_local_real',
        'goles_visitante_real',
        'tendencia_real'     // <-- AGREGAR ESTO
    ];
}
