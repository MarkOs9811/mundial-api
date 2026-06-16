<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator; // <-- Usaremos esto para controlar la respuesta
use App\Models\User;
use App\Models\Partido;
use App\Models\prediccione;
use Illuminate\Support\Facades\DB;

class PrediccionController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validación Inteligente según el TIPO DE VOTO
        $validator = Validator::make($request->all(), [
            'correo' => 'required|email',
            'partido_id' => 'required|integer',
            'tipo_voto' => 'required|in:MARCADOR,TENDENCIA',

            // Si elige MARCADOR, exigimos goles numéricos
            'goles_local' => 'required_if:tipo_voto,MARCADOR|integer|min:0|nullable',
            'goles_visitante' => 'required_if:tipo_voto,MARCADOR|integer|min:0|nullable',

            // Si elige TENDENCIA, exigimos que nos diga quién gana
            'tendencia_predicha' => 'required_if:tipo_voto,TENDENCIA|in:LOCAL,EMPATE,VISITA|nullable',
            'nombre_real' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Faltan datos', 'errors' => $validator->errors()], 422);
        }

        try {
            DB::beginTransaction();

            $user = User::firstOrCreate(
                ['email' => $request->correo],
                ['name' => $request->nombre_real ?? explode('@', $request->correo)[0]]
            );
            $partido = Partido::find($request->partido_id);

            if (!$partido || $partido->estado !== 'Programado') {
                return response()->json(['success' => false, 'message' => 'Partido no disponible'], 403);
            }

            // Deducir tendencia si es que votaron por marcador exacto (Para facilitar el cálculo de puntos luego)
            $tendenciaFinal = $request->tendencia_predicha;
            if ($request->tipo_voto === 'MARCADOR') {
                $tendenciaFinal = 'EMPATE';
                if ($request->goles_local > $request->goles_visitante) $tendenciaFinal = 'LOCAL';
                if ($request->goles_local < $request->goles_visitante) $tendenciaFinal = 'VISITA';
            }

            // Actualizar o Crear
            $prediccion = Prediccione::updateOrCreate(
                ['user_id' => $user->id, 'partido_id' => $partido->id],
                [
                    'tipo_voto' => $request->tipo_voto,
                    'tendencia_predicha' => $tendenciaFinal,
                    // Si el voto fue tendencia genérica, guardamos NULL en los goles
                    'goles_local' => $request->tipo_voto === 'MARCADOR' ? $request->goles_local : null,
                    'goles_visitante' => $request->tipo_voto === 'MARCADOR' ? $request->goles_visitante : null,
                ]
            );

            DB::commit();

            return response()->json(['success' => true, 'message' => '¡Pronóstico sellado con éxito!'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error', 'error' => $e->getMessage()], 500);
        }
    }
}
