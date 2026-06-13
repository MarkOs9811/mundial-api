<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class RankingController extends Controller
{
    public function index()
    {
        // Traemos todos los usuarios ordenados por puntos y luego por aciertos exactos
        $ranking = User::orderBy('puntos_totales', 'desc')
            ->orderBy('aciertos_exactos', 'desc')
            ->get(['id', 'name', 'email', 'puntos_totales', 'aciertos_exactos']);

        return response()->json($ranking);
    }
}
