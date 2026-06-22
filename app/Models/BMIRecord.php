<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BMIRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'weight',
        'height',
        'bmi',
        'category'
    ];
}