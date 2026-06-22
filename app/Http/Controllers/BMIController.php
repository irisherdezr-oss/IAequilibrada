<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BMIRecord;

class BMIController extends Controller
{
    public function calculate(Request $request)
    {
        if (!$request->peso || !$request->altura) {
            return response()->json([
                "error" => "Faltan datos"
            ], 400);
        }

        $peso = $request->peso;
        $altura = $request->altura;

        $imc = $peso / ($altura * $altura);

        if ($imc < 18.5) {
            $consejo = "Estás bajo peso";
        } elseif ($imc < 25) {
            $consejo = "Peso normal";
        } else {
            $consejo = "Sobrepeso";
        }

        // TEMPORALMENTE COMENTA ESTO
        /*
        BMIRecord::create([
            'peso' => $peso,
            'altura' => $altura,
            'imc' => $imc,
            'consejo' => $consejo
        ]);
        */

        return response()->json([
            "imc" => round($imc, 2),
            "consejo" => $consejo
        ]);
    }
}