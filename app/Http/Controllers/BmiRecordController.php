<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BmiRecord;

class BmiRecordController extends Controller
{
    public function store(Request $request)
    {
        $peso = $request->peso;
        $altura = $request->altura;

        $imc = $peso / ($altura * $altura);

        if ($imc < 18.5) {
            $categoria = "Bajo peso";
        } elseif ($imc < 25) {
            $categoria = "Peso normal";
        } elseif ($imc < 30) {
            $categoria = "Sobrepeso";
        } else {
            $categoria = "Obesidad";
        }

        // ✅ CORRECCIÓN IMPORTANTE: BmiRecord (no BMIRecord)
        BmiRecord::create([
            'weight' => $peso,
            'height' => $altura,
            'bmi' => $imc,
            'category' => $categoria
        ]);
        return redirect('/historial')->with('success', 'IMC guardado correctamente');

        return view('resultado', compact('imc', 'categoria'));
    }

    public function historial()
    {
        $datos = BmiRecord::all();

        // ✅ CORRECCIÓN: el campo es "bmi", no "imc"
        $promedio = BmiRecord::avg('bmi');

        return view('historial', compact('datos', 'promedio'));
    }
}