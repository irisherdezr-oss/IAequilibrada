<?php

namespace App\Http\Controllers;

use App\Models\ResultadoIMC;
use Illuminate\Http\Request;

class IMCController extends Controller
{
    public function calcular(Request $request)
    {
        $peso = $request->peso;
        $altura = $request->altura;

        $imc = $peso / ($altura * $altura);

        if ($imc < 18.5) {
            $categoria = "Bajo peso";
            $color = "blue";
        } elseif ($imc < 24.9) {
            $categoria = "Normal";
            $color = "green";
        } elseif ($imc < 29.9) {
            $categoria = "Sobrepeso";
            $color = "orange";
        } else {
            $categoria = "Obesidad";
            $color = "red";
        }

        ResultadoIMC::create([
            'peso' => $peso,
            'altura' => $altura,
            'imc' => $imc,
            'categoria' => $categoria
        ]);

        return back()->with([
            'imc' => round($imc, 2),
            'categoria' => $categoria,
            'color' => $color
        ]);
    }

    public function historial()
    {
        $datos = ResultadoIMC::orderBy('id', 'desc')->get();
        $promedio = ResultadoIMC::avg('imc');

        return view('historial', compact('datos', 'promedio'));
    }
}