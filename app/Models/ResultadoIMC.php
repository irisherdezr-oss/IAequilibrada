<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResultadoIMC extends Model
{
    protected $table = 'resultado_imc';

    protected $fillable = [
        'peso',
        'altura',
        'imc',
        'categoria'
    ];
}