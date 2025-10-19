<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resultados;

class ResultadosController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Muestra la vista con la gráfica
    public function index()
    {
        return view('resultados.index');
    }

      // Muestra la vista con la gráfica
    public function obtenerResultadosJson()
{
    $votos = \App\Models\VotosTodos::select(
        \DB::raw('SUM(c_libre) as c_libre'),
        \DB::raw('SUM(c_pdc) as c_pdc'),
        \DB::raw('SUM(voto_blanco) as voto_blanco'),
        \DB::raw('SUM(voto_nulo) as voto_nulo')
    )->first();

    $votosC_Libre = $votos->c_libre ?? 0;
    $votosC_Pdc = $votos->c_pdc ?? 0;
    $votosBlanco = $votos->voto_blanco ?? 0;
    $votosNulos = $votos->voto_nulo ?? 0;

    $totalVotos = $votosC_Libre + $votosC_Pdc + $votosBlanco + $votosNulos;

    if ($totalVotos == 0) {
        return response()->json([
            'porcentajes' => [
                'Votos Libre' => 0,
                'Votos PDC' => 0,
                'Votos en Blanco' => 0,
                'Votos Nulos' => 0,
            ],
            'valores' => [
                'Votos Libre' => 0,
                'Votos PDC' => 0,
                'Votos en Blanco' => 0,
                'Votos Nulos' => 0,
            ],
            'total' => 0
        ]);
    }

    return response()->json([
        'porcentajes' => [
            'Votos Libre' => round(($votosC_Libre / $totalVotos) * 100, 2),
            'Votos PDC' => round(($votosC_Pdc / $totalVotos) * 100, 2),
            'Votos en Blanco' => round(($votosBlanco / $totalVotos) * 100, 2),
            'Votos Nulos' => round(($votosNulos / $totalVotos) * 100, 2),
        ],
        'valores' => [
            'Votos Libre' => $votosC_Libre,
            'Votos PDC' => $votosC_Pdc,
            'Votos en Blanco' => $votosBlanco,
            'Votos Nulos' => $votosNulos,
        ],
        'total' => $totalVotos
    ]);
}
}
