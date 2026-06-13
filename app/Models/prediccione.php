<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class prediccione extends Model
{
    protected $guarded = [];
    protected $fillable = [
        'user_id',
        'partido_id',
        'tipo_voto',           // <-- AGREGAR
        'tendencia_predicha',  // <-- AGREGAR
        'goles_local',
        'goles_visitante',
        'puntos_ganados',      // <-- AGREGAR (¡ESTE ES EL QUE FALTABA!)
        'intentos'             // <-- AGREGAR (Del paso anterior)
    ];
}
