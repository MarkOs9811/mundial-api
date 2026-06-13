<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Partido;
use App\Models\prediccione;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PartidoController extends Controller
{
    public function index()
    {
        $partidos = Partido::all();

        $resultado = $partidos->map(function ($partido) {

            $totalVotosPartido = DB::table('predicciones')
                ->where('partido_id', $partido->id)
                ->count();

            // CONSULTA MEJORADA: Agrupa por todo lo necesario para no perder información
            $topMarcadores = DB::table('predicciones')
                ->select('tipo_voto', 'tendencia_predicha', 'goles_local', 'goles_visitante', DB::raw('count(*) as cantidad'))
                ->where('partido_id', $partido->id)
                ->groupBy('tipo_voto', 'tendencia_predicha', 'goles_local', 'goles_visitante')
                ->orderBy('cantidad', 'desc')
                ->limit(3)
                ->get()
                ->map(function ($item) use ($totalVotosPartido) {
                    $porcentaje = $totalVotosPartido > 0
                        ? round(($item->cantidad / $totalVotosPartido) * 100)
                        : 0;

                    return [
                        'tipo_voto' => $item->tipo_voto,
                        'tendencia_predicha' => $item->tendencia_predicha,
                        'goles_local' => $item->goles_local,
                        'goles_visitante' => $item->goles_visitante,
                        'porcentaje' => $porcentaje . '%'
                    ];
                });

            return [
                'id' => $partido->id,
                'estado' => $partido->estado,
                'top_predicciones' => $topMarcadores, // Ahora React recibirá toda la data necesaria
                'fixture' => [
                    'id' => $partido->id,
                    'date' => $partido->fecha_inicio,
                    'status' => [
                        'short' => $partido->estado === 'Finalizado' ? 'FT' : ($partido->estado === 'En Juego' ? '1H' : 'NS')
                    ],
                    'venue' => ['name' => 'Estadio por Definir']
                ],
                'league' => [
                    'round' => $partido->grupo
                ],
                'teams' => [
                    'home' => [
                        'name' => $partido->equipo_local,
                        'logo' => $partido->logo_local
                    ],
                    'away' => [
                        'name' => $partido->equipo_visitante,
                        'logo' => $partido->logo_visitante
                    ]
                ],
                'goals' => [
                    'home' => $partido->goles_local_real,
                    'away' => $partido->goles_visitante_real
                ]
            ];
        });

        return response()->json($resultado);
    }

    public function actualizarMarcador(Request $request, $id)
    {
        $request->validate([
            'goles_local' => 'required|integer|min:0',
            'goles_visitante' => 'required|integer|min:0',
        ]);

        try {
            DB::beginTransaction();

            $partido = Partido::find($id);

            if (!$partido) {
                return response()->json(['success' => false, 'message' => 'Partido no encontrado'], 404);
            }

            // 1. DEDUCIMOS AUTOMÁTICAMENTE LA TENDENCIA
            $golesLocal = $request->input('goles_local');
            $golesVisita = $request->input('goles_visitante');

            $tendencia = 'EMPATE';
            if ($golesLocal > $golesVisita) {
                $tendencia = 'LOCAL';
            } elseif ($golesLocal < $golesVisita) {
                $tendencia = 'VISITA';
            }

            // 2. ACTUALIZAMOS EL PARTIDO CON TODOS LOS DATOS
            $partido->update([
                'goles_local_real' => $golesLocal,
                'goles_visitante_real' => $golesVisita,
                'tendencia_real' => $tendencia, // Guardamos el texto explícito
                'estado' => 'Finalizado',
            ]);

            // ==========================================
            // 3. LÓGICA DE CÁLCULO DE PUNTOS
            // ==========================================

            // Traemos todas las predicciones asociadas a este partido
            // Traemos todas las predicciones asociadas a este partido
            $predicciones = Prediccione::where('partido_id', $partido->id)->get();

            foreach ($predicciones as $prediccion) {
                $puntos = 0; // Por defecto siempre es cero

                // A) Si el usuario votó un MARCADOR EXACTO
                if ($prediccion->tipo_voto === 'MARCADOR') {
                    // Solo sumas 3 puntos SI Y SOLO SI acierta ambos goles
                    if ($prediccion->goles_local == $golesLocal && $prediccion->goles_visitante == $golesVisita) {
                        $puntos = 3;
                    }
                    // Si no le atinó al marcador exacto, no suma nada. Cero.
                }

                // B) Si el usuario votó TENDENCIA (Gana Local, Visita o Empate)
                elseif ($prediccion->tipo_voto === 'TENDENCIA') {
                    // Si acierta quién ganó o el empate, se lleva su puntito
                    if ($prediccion->tendencia_predicha === $tendencia) {
                        $puntos = 1;
                    }
                }

                // Actualizamos la predicción con los puntos calculados (0, 1 o 3)
                $prediccion->update(['puntos_ganados' => $puntos]);

                // ==========================================
                // 4. RECALCULAR TOTALES DEL USUARIO (Esto se mantiene igual)
                // ==========================================
                $user = User::find($prediccion->user_id);

                if ($user) {
                    $historialPredicciones = Prediccione::where('user_id', $user->id)->get();

                    $user->update([
                        'puntos_totales' => $historialPredicciones->sum('puntos_ganados'),
                        'aciertos_exactos' => $historialPredicciones->where('puntos_ganados', 3)->count()
                    ]);
                }
            }
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => '¡Marcador oficial actualizado y puntos repartidos!',
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}
